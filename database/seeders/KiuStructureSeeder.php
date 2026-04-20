<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Course;
use Illuminate\Database\Seeder;

class KiuStructureSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'School of Computing and Information Technology',
                'code' => 'SCIT',
                'courses' => [
                    ['name' => 'Bachelor of Science in Computer Science', 'code' => 'BCS', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Bachelor of Science in Information Technology', 'code' => 'BIT', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Bachelor of Science in Software Engineering', 'code' => 'BSE', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Diploma in Computer Science', 'code' => 'DCS', 'course_type' => 'diploma', 'duration_years' => 2],
                    ['name' => 'Diploma in Information Technology', 'code' => 'DIT', 'course_type' => 'diploma', 'duration_years' => 2],
                ],
            ],
            [
                'name' => 'School of Engineering and Applied Sciences',
                'code' => 'SEAS',
                'courses' => [
                    ['name' => 'Bachelor of Science in Civil Engineering', 'code' => 'BCE', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Bachelor of Science in Electrical Engineering', 'code' => 'BEE', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Bachelor of Science in Mechanical Engineering', 'code' => 'BME', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Diploma in Civil Engineering', 'code' => 'DCE', 'course_type' => 'diploma', 'duration_years' => 2],
                ],
            ],
            [
                'name' => 'School of Business and Management',
                'code' => 'SBM',
                'courses' => [
                    ['name' => 'Bachelor of Business Administration', 'code' => 'BBA', 'course_type' => 'bachelor', 'duration_years' => 3],
                    ['name' => 'Bachelor of Commerce', 'code' => 'BCOM', 'course_type' => 'bachelor', 'duration_years' => 3],
                    ['name' => 'Bachelor of Science in Accounting and Finance', 'code' => 'BAF', 'course_type' => 'bachelor', 'duration_years' => 3],
                    ['name' => 'Diploma in Business Administration', 'code' => 'DBA', 'course_type' => 'diploma', 'duration_years' => 2],
                ],
            ],
            [
                'name' => 'School of Health Sciences',
                'code' => 'SHS',
                'courses' => [
                    ['name' => 'Bachelor of Science in Nursing', 'code' => 'BNS', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Bachelor of Pharmacy', 'code' => 'BPHARM', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Bachelor of Science in Public Health', 'code' => 'BPH', 'course_type' => 'bachelor', 'duration_years' => 3],
                    ['name' => 'Diploma in Nursing', 'code' => 'DNS', 'course_type' => 'diploma', 'duration_years' => 2],
                ],
            ],
            [
                'name' => 'School of Education',
                'code' => 'SED',
                'courses' => [
                    ['name' => 'Bachelor of Education (Arts)', 'code' => 'BEDA', 'course_type' => 'bachelor', 'duration_years' => 3],
                    ['name' => 'Bachelor of Education (Science)', 'code' => 'BEDS', 'course_type' => 'bachelor', 'duration_years' => 3],
                    ['name' => 'Diploma in Education', 'code' => 'DED', 'course_type' => 'diploma', 'duration_years' => 2],
                ],
            ],
            [
                'name' => 'School of Law',
                'code' => 'SOL',
                'courses' => [
                    ['name' => 'Bachelor of Laws', 'code' => 'LLB', 'course_type' => 'bachelor', 'duration_years' => 4],
                    ['name' => 'Diploma in Law', 'code' => 'DL', 'course_type' => 'diploma', 'duration_years' => 2],
                ],
            ],
        ];

        foreach ($departments as $deptData) {
            $courses = $deptData['courses'];
            unset($deptData['courses']);

            $department = Department::updateOrCreate(
                ['code' => $deptData['code']],
                $deptData
            );

            foreach ($courses as $courseData) {
                $courseData['department_id'] = $department->id;
                Course::updateOrCreate(
                    ['code' => $courseData['code']],
                    $courseData
                );
            }
        }
    }
}
