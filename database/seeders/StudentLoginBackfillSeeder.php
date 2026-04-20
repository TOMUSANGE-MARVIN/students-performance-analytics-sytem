<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentLoginBackfillSeeder extends Seeder
{
    private const SHARED_PASSWORD = 'student12345';

    public function run(): void
    {
        $passwordHash = Hash::make(self::SHARED_PASSWORD);

        $students = Student::select(['id', 'name', 'email', 'enrollment_no', 'department_id'])->orderBy('id')->get();
        $existingUsers = User::whereNotNull('student_id')->get()->keyBy('student_id');

        $usedEmails = [];
        User::whereNotNull('email')->pluck('email')->each(function ($email) use (&$usedEmails) {
            $usedEmails[strtolower(trim($email))] = true;
        });

        $updatedStudents = 0;
        $createdUsers = 0;
        $updatedUsers = 0;

        DB::transaction(function () use (
            $students,
            $existingUsers,
            &$usedEmails,
            $passwordHash,
            &$updatedStudents,
            &$createdUsers,
            &$updatedUsers
        ) {
            foreach ($students as $student) {
                $studentUser = $existingUsers->get($student->id);
                $currentStudentEmail = $student->email ? strtolower(trim($student->email)) : null;
                $currentUserEmail = $studentUser?->email ? strtolower(trim($studentUser->email)) : null;

                // Free current linked emails so they can be reused by this same student.
                if ($currentStudentEmail) {
                    unset($usedEmails[$currentStudentEmail]);
                }
                if ($currentUserEmail) {
                    unset($usedEmails[$currentUserEmail]);
                }

                $loginEmail = $this->resolveUniqueLoginEmail($student, $usedEmails);
                $usedEmails[$loginEmail] = true;

                if ($student->email !== $loginEmail) {
                    $student->update(['email' => $loginEmail]);
                    $updatedStudents++;
                }

                $payload = [
                    'name' => $student->name,
                    'email' => $loginEmail,
                    'password' => $passwordHash,
                    'role' => 'student',
                    'department_id' => $student->department_id,
                    'student_id' => $student->id,
                ];

                if ($studentUser) {
                    $studentUser->update($payload);
                    $updatedUsers++;
                } else {
                    User::create($payload);
                    $createdUsers++;
                }
            }
        });

        $this->command->info("Student login backfill complete. Shared password: " . self::SHARED_PASSWORD);
        $this->command->info("Student emails updated: {$updatedStudents}");
        $this->command->info("Student user accounts created: {$createdUsers}");
        $this->command->info("Student user accounts updated: {$updatedUsers}");
    }

    private function resolveUniqueLoginEmail(Student $student, array $usedEmails): string
    {
        $preferred = $student->email ? strtolower(trim($student->email)) : null;
        $baseEmail = filter_var($preferred, FILTER_VALIDATE_EMAIL)
            ? $preferred
            : $this->buildDefaultEmail($student);

        $candidate = $baseEmail;
        $counter = 1;
        while (isset($usedEmails[$candidate])) {
            [$localPart, $domainPart] = explode('@', $baseEmail, 2);
            $candidate = "{$localPart}+{$counter}@{$domainPart}";
            $counter++;
        }

        return $candidate;
    }

    private function buildDefaultEmail(Student $student): string
    {
        $identifier = $student->enrollment_no ?: 'student-' . $student->id;
        $normalized = strtolower(preg_replace('/[^a-z0-9]+/', '', $identifier));
        if ($normalized === '') {
            $normalized = 'student' . $student->id;
        }

        return $normalized . '@students.kiu.ac.ug';
    }
}

