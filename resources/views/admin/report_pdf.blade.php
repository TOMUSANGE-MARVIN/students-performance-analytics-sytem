<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Student Report</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #2d2d2d;
            background: #f7f9fc;
            line-height: 1.7;
            padding: 30px;
            margin: 0;
        }

        h1,
        h2 {
            font-family: 'Roboto', sans-serif;
            font-weight: 600;
            color: #16a34a;
        }

        h1 {
            font-size: 28px;
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 2px solid #16a34a;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        h2 {
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e2e2e2;
        }

        .report-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo {
            max-height: 80px;
            margin-bottom: 15px;
        }

        .badge {
            display: inline-block;
            background-color: #16a34a;
            color: #fff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .section {
            background: #ffffff;
            padding: 22px 25px;
            border-radius: 10px;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 32px;
            page-break-inside: avoid;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
            gap: 10px;
        }

        .info-label {
            width: 220px;
            font-weight: 500;
            color: #6a6a6a;
            flex-shrink: 0;
        }

        .info-value {
            font-weight: 500;
            color: #2b2b2b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 13px;
        }

        th,
        td {
            padding: 10px 12px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background-color: #16a34a;
            color: #fff;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.4px;
            border-bottom: 1px solid #1b9e50;
        }

        td {
            background-color: #ffffff;
            border-bottom: 1px solid #eaeaea;
        }

        tr:nth-child(even) td {
            background-color: #f5f5f5;
        }

        tr:hover td {
            background-color: #f1f1f1;
        }

        .highlight {
            background-color: #fff5e0;
            color: #d35400;
            padding: 3px 7px;
            border-radius: 4px;
            font-weight: 600;
        }

        .report-footer {
            margin-top: 60px;
            text-align: center;
            font-size: 12px;
            color: #888;
            border-top: 1px solid #ccc;
            padding-top: 15px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }

            .section {
                box-shadow: none;
            }

            .report-footer {
                border-top: none;
            }

            .badge {
                background-color: #16a34a !important;
                color: #fff !important;
            }

            a {
                color: black;
                text-decoration: none;
            }
        }
    </style>

</head>

<body>

    <div class="report-header">
        <div class="logo-container">
            <p style="font-size: 24px; font-weight: 700; color: #16a34a; margin-bottom: 5px;">Kampala International University</p>
        </div>
        <h1>Student Report</h1>
    </div>

    {{-- Basic Information --}}
    <div class="section">
        <h2>Basic Information</h2>
        <div class="info-row"><span class="info-label">SR No:</span> <span class="info-value">{{ $student->sr_no ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Name:</span> <span class="info-value">{{ $student->name }}</span></div>
        <div class="info-row"><span class="info-label">Enrollment No:</span> <span class="info-value">{{ $student->enrollment_no }}</span></div>
        <div class="info-row"><span class="info-label">Department:</span> <span class="info-value">{{ $student->departmentModel->name ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Course:</span> <span class="info-value">{{ $student->course->name ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Academic Year:</span> <span class="info-value">{{ $student->academic_year ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Year / Semester:</span> <span class="info-value">{{ $student->current_year ?? '-' }} / {{ $student->current_semester ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Date of Birth:</span> <span class="info-value">{{ $student->dob ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Gender:</span> <span class="info-value">{{ ucfirst($student->gender ?? '-') }}</span></div>
        <div class="info-row"><span class="info-label">Address:</span> <span class="info-value">{{ $student->address ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Email:</span> <span class="info-value">{{ $student->email ?? '-' }}</span></div>
    </div>

    {{-- Contact --}}
    @if(in_array('contact', $fields))
    <div class="section">
        <h2>Contact Details</h2>
        <div class="info-row"><span class="info-label">Student Mobile:</span> <span class="info-value">{{ $student->contact->student_mobile ?? '-' }}</span></div>
        <div class="info-row"><span class="info-label">Father Mobile:</span> <span class="info-value">{{ $student->contact->father_mobile ?? '-' }}</span></div>
    </div>
    @endif

    {{-- Results --}}
    @if(in_array('results', $fields))
    <div class="section">
        <h2>Results</h2>
        <table>
            <thead>
                <tr>
                    <th>Semester</th>
                    <th>SGPA</th>
                </tr>
            </thead>
            <tbody>
                @foreach($student->results as $r)
                <tr>
                    <td>{{ $r->semester }}</td>
                    <td>{{ $r->sgpa ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    {{-- Summary --}}
    @if(in_array('summary', $fields))
    <div class="section">
        <h2>Summary</h2>
        <div class="info-row"><span class="info-label">CGPA:</span> <span class="info-value">{{ $student->summary->cgpa ?? 'N/A' }}</span></div>
    </div>
    @endif

</body>

</html>
