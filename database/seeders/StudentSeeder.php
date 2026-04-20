<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\Student;
use App\Models\StudentContact;
use App\Models\StudentFollowup;
use App\Models\StudentResult;
use App\Models\StudentSummary;
use App\Models\User;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing student data (child tables first due to FK constraints)
        StudentFollowup::query()->delete();
        StudentSummary::query()->delete();
        StudentResult::query()->delete();
        StudentContact::query()->delete();
        Student::query()->delete();

        $adminUserId = User::where('role', 'super_admin')->value('id') ?? 1;

        $courses = Course::with('department')->get();
        $academicYears = ['2023/2024', '2024/2025', '2025/2026'];

        // Ugandan names pool
        $maleFirst = ['James', 'Joseph', 'David', 'Samuel', 'Peter', 'Isaac', 'Moses', 'Daniel', 'Patrick', 'Brian',
            'Robert', 'John', 'Andrew', 'Emmanuel', 'Alex', 'Martin', 'Kenneth', 'Richard', 'Stephen', 'Timothy',
            'Gerald', 'Paul', 'Michael', 'Fred', 'Henry', 'Frank', 'Dennis', 'Simon', 'Jonathan', 'Ronald'];
        $femaleFirst = ['Sarah', 'Grace', 'Mary', 'Ruth', 'Esther', 'Faith', 'Patience', 'Joy', 'Hope', 'Peace',
            'Naomi', 'Rebecca', 'Judith', 'Agnes', 'Betty', 'Dorothy', 'Irene', 'Catherine', 'Florence', 'Brenda',
            'Sharon', 'Rachel', 'Diana', 'Lillian', 'Viola', 'Harriet', 'Prossy', 'Annet', 'Carol', 'Janet'];
        $lastNames = ['Mugisha', 'Nakamya', 'Tumusiime', 'Apio', 'Okello', 'Namubiru', 'Kato', 'Nalwanga',
            'Ssempijja', 'Nabukenya', 'Byaruhanga', 'Atwine', 'Nankya', 'Lubega', 'Muwanga', 'Kasozi',
            'Nakirya', 'Bwire', 'Ainomugisha', 'Karungi', 'Odongo', 'Nsubuga', 'Akello', 'Kiiza',
            'Mbabazi', 'Atuhaire', 'Tumwine', 'Nassali', 'Kyomuhendo', 'Asiimwe', 'Baguma', 'Nansubuga',
            'Birungi', 'Mukasa', 'Kagoda', 'Nuwagaba', 'Musinguzi', 'Tusiime', 'Ampaire', 'Natukunda'];

        $addresses = [
            'Kampala', 'Wakiso', 'Mukono', 'Jinja', 'Mbarara', 'Gulu', 'Lira', 'Mbale',
            'Fort Portal', 'Masaka', 'Entebbe', 'Soroti', 'Kabale', 'Arua', 'Tororo',
            'Hoima', 'Kasese', 'Mityana', 'Iganga', 'Busia',
        ];

        $srNo = 1;
        $studentId = 0;

        foreach ($courses as $course) {
            $totalSemesters = $course->duration_years * 2;

            // Generate 3-6 students per course per academic year
            foreach ($academicYears as $academicYear) {
                $yearStart = (int) substr($academicYear, 0, 4);
                $studentsCount = rand(3, 6);

                for ($s = 0; $s < $studentsCount; $s++) {
                    $studentId++;
                    $isMale = rand(0, 1);
                    $gender = $isMale ? 'male' : 'female';
                    $firstName = $isMale
                        ? $maleFirst[array_rand($maleFirst)]
                        : $femaleFirst[array_rand($femaleFirst)];
                    $lastName = $lastNames[array_rand($lastNames)];
                    $name = "$firstName $lastName";

                    // Registration number: YYYY-MM-NNNNN
                    $regMonth = str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT);
                    $regSerial = str_pad($studentId + 10000, 5, '0', STR_PAD_LEFT);
                    $enrollmentNo = "{$yearStart}-{$regMonth}-{$regSerial}";

                    // Current progress: random year within course duration
                    $currentYear = rand(1, $course->duration_years);
                    $currentSemester = rand(1, 2); // semester 1 or 2 within the year
                    // Absolute semester number (for attendance/results records)
                    $completedSemester = ($currentYear - 1) * 2 + $currentSemester;

                    $dob = date('Y-m-d', mktime(0, 0, 0, rand(1, 12), rand(1, 28), rand(1998, 2005)));

                    $student = Student::create([
                        'sr_no' => $srNo++,
                        'name' => $name,
                        'enrollment_no' => $enrollmentNo,
                        'department_id' => $course->department_id,
                        'course_id' => $course->id,
                        'academic_year' => $academicYear,
                        'current_year' => $currentYear,
                        'current_semester' => $currentSemester,
                        'dob' => $dob,
                        'gender' => $gender,
                        'email' => strtolower($firstName . '.' . $lastName . $studentId) . '@students.kiu.ac.ug',
                        'address' => $addresses[array_rand($addresses)],
                        'department' => $course->department->name,
                        'school' => $course->department->code,
                        'division' => '',
                    ]);

                    // Contact
                    StudentContact::create([
                        'student_id' => $student->id,
                        'student_mobile' => '+256' . rand(70, 79) . rand(1000000, 9999999),
                        'father_mobile' => '+256' . rand(70, 79) . rand(1000000, 9999999),
                    ]);

                    // Results for completed semesters
                    $sgpaSum = 0;
                    $sgpaCount = 0;
                    for ($sem = 1; $sem <= $completedSemester; $sem++) {
                        $sgpa = round(rand(20, 50) / 10, 2); // 2.0 - 5.0
                        $sgpaSum += $sgpa;
                        $sgpaCount++;

                        StudentResult::create([
                            'student_id' => $student->id,
                            'semester' => $sem,
                            'sgpa' => $sgpa,
                        ]);
                    }
                    // Empty result rows for remaining semesters
                    for ($sem = $completedSemester + 1; $sem <= $totalSemesters; $sem++) {
                        StudentResult::create([
                            'student_id' => $student->id,
                            'semester' => $sem,
                            'sgpa' => null,
                        ]);
                    }

                    // Summary
                    $cgpa = $sgpaCount > 0 ? round($sgpaSum / $sgpaCount, 2) : null;
                    StudentSummary::create([
                        'student_id' => $student->id,
                        'cgpa' => $cgpa,
                    ]);

                    // Follow-ups (some students get 1-3 follow-ups)
                    if (rand(1, 3) === 1) {
                        $followupCount = rand(1, 3);
                        for ($f = 0; $f < $followupCount; $f++) {
                            $remarks = [
                                'Student needs academic counseling',
                                'Low attendance warning issued',
                                'Parent contacted regarding performance',
                                'Student requested course change guidance',
                                'Retake examination scheduled',
                                'Student showing improvement in attendance',
                                'Financial clearance pending',
                                'Health-related absence documented',
                                'Disciplinary notice issued',
                                'Academic probation review',
                                'Scholarship application follow-up',
                                'Internship placement discussion',
                                'Student excelling, recommended for dean\'s list',
                                'Missing coursework deadline reminder',
                                'Group project conflict mediation',
                            ];
                            StudentFollowup::create([
                                'student_id' => $student->id,
                                'followup_date' => now()->subDays(rand(1, 180))->format('Y-m-d'),
                                'remark' => $remarks[array_rand($remarks)],
                                'created_by' => $adminUserId,
                                'updated_by' => $adminUserId,
                            ]);
                        }
                    }
                }
            }
        }

        $this->command->info("Seeded {$studentId} students across all KIU departments and courses.");
    }
}
