<?php
session_start();

if (!isset($_SESSION['students'])) {
    $_SESSION['students'] = [
        'James Wilson' => [
            ['subject' => 'Mathematics', 'grade' => 78],
            ['subject' => 'Science', 'grade' => 85],
            ['subject' => 'History', 'grade' => 82],
        ],
       
    ];
}

$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_student'])) {
    $studentName = $_POST['student_name'];
    if (isset($_SESSION['students'][$studentName])) {
        unset($_SESSION['students'][$studentName]);
        $successMessage = "Student '{$studentName}' deleted successfully!";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_grade'])) {
    $studentName = $_POST['student_name'];
    $gradeIndex = intval($_POST['grade_index']);
    if (isset($_SESSION['students'][$studentName][$gradeIndex])) {
        unset($_SESSION['students'][$studentName][$gradeIndex]);
        $_SESSION['students'][$studentName] = array_values($_SESSION['students'][$studentName]);
        
        if (empty($_SESSION['students'][$studentName])) {
            unset($_SESSION['students'][$studentName]);
            $successMessage = "Last grade deleted. Student removed.";
        } else {
            $successMessage = "Grade deleted successfully!";
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_grade'])) {
    $studentName = $_POST['student_name'];
    $gradeIndex = intval($_POST['grade_index']);
    $newSubject = trim($_POST['subject']);
    $newGrade = intval($_POST['grade']);
    
    if (isset($_SESSION['students'][$studentName][$gradeIndex]) && !empty($newSubject) && $newGrade >= 0 && $newGrade <= 100) {
        $_SESSION['students'][$studentName][$gradeIndex] = [
            'subject' => htmlspecialchars($newSubject),
            'grade' => $newGrade
        ];
        $successMessage = "Grade updated successfully!";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_subject'])) {
    $name = trim($_POST['student_name']);
    $subject = trim($_POST['subject']);
    $grade = intval($_POST['grade']);

    if (!empty($name) && !empty($subject) && $grade >= 0 && $grade <= 100) {
        if (!isset($_SESSION['students'][$name])) {
            $_SESSION['students'][$name] = [];
        }
        $_SESSION['students'][$name][] = [
            'subject' => htmlspecialchars($subject),
            'grade' => $grade
        ];
        $successMessage = 'Subject added successfully to ' . htmlspecialchars($name) . '!';
    }
}

$students = $_SESSION['students'];

function getLetterGrade($score) {
    if ($score >= 90) return 'A';
    if ($score >= 80) return 'B';
    if ($score >= 70) return 'C';
    if ($score >= 60) return 'D';
    if ($score >= 50) return 'E';
    return 'F';
}

function calculateAverage($subjects) {
    if (count($subjects) === 0) return 0;
    $total = array_sum(array_column($subjects, 'grade'));
    return round($total / count($subjects), 2);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Book | Laboratory Assignment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            padding: 3rem 1rem;
            color: #e0e0e0;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 2rem;
            animation: fadeIn 0.6s ease-out;
        }

        .header h1 {
            font-size: 2rem;
            color: #f5f5f5;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .header-dot {
            width: 8px;
            height: 8px;
            background: #666;
            border-radius: 50%;
        }

        .subtitle {
            color: #888;
            font-size: 0.875rem;
            margin-left: 1.5rem;
        }

        .notebook-wrapper {
            position: relative;
            animation: slideUp 0.8s ease-out 0.2s backwards;
        }

        .notebook-holes {
            position: absolute;
            left: 2rem;
            top: 3rem;
            bottom: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            z-index: 10;
        }

        .hole {
            width: 12px;
            height: 12px;
            background: #0a0a0a;
            border: 2px solid #444;
            border-radius: 50%;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.5);
        }

        .notebook-paper {
            background: #1f1f1f;
            border-radius: 8px;
            box-shadow: 
                0 20px 50px rgba(0,0,0,0.4),
                0 0 0 1px #333;
            margin-left: 1rem;
            position: relative;
            overflow: hidden;
        }

        .margin-line {
            position: absolute;
            left: 5rem;
            top: 0;
            bottom: 0;
            width: 2px;
            background: rgba(185, 28, 28, 0.3);
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 2;
            padding: 2rem 2rem 2rem 6rem;
        }

        .controls {
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            background: #2a2a2a;
            color: #e0e0e0;
            border: 1px solid #444;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .btn:hover {
            background: #333;
            border-color: #555;
            transform: translateY(-1px);
        }

        .btn:active {
            transform: translateY(0);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        thead {
            background: #2a2a2a;
            border-bottom: 2px solid #444;
        }

        th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #f5f5f5;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: background 0.2s;
        }

        th:hover {
            background: #333;
        }

        tbody tr {
            border-bottom: 1px solid #2a2a2a;
            transition: all 0.3s;
            animation: tableRow 0.5s ease-out backwards;
        }

        tbody tr:nth-child(1) { animation-delay: 0.1s; }
        tbody tr:nth-child(2) { animation-delay: 0.2s; }
        tbody tr:nth-child(3) { animation-delay: 0.3s; }
        tbody tr:nth-child(4) { animation-delay: 0.4s; }
        tbody tr:nth-child(5) { animation-delay: 0.5s; }

        tbody tr:hover {
            background: #252525;
            transform: translateX(4px);
            cursor: pointer;
        }

        td {
            padding: 1rem;
            color: #d0d0d0;
        }

        .grade {
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            display: inline-block;
        }

        .grade-a { background: #1a3a1a; color: #4ade80; }
        .grade-b { background: #2a3a1a; color: #a3e635; }
        .grade-c { background: #3a3a1a; color: #fbbf24; }
        .grade-d { background: #3a2a1a; color: #fb923c; }
        .grade-f { background: #3a1a1a; color: #f87171; }

        .footer {
            margin-top: 1.5rem;
            text-align: center;
            color: #666;
            font-size: 0.75rem;
            animation: fadeInDelay 0.8s ease-out 0.5s backwards;
        }

        .average-display {
            background: #2a2a2a;
            padding: 1rem;
            border-radius: 4px;
            margin-top: 1rem;
            border: 1px solid #444;
            display: none;
        }

        .average-display.show {
            display: block;
            animation: fadeIn 0.4s ease-out;
        }

        .input-form {
            background: #252525;
            padding: 1.5rem;
            border-radius: 4px;
            margin-bottom: 2rem;
            border: 1px solid #444;
            animation: fadeIn 0.6s ease-out;
        }

        .form-title {
            font-size: 1.25rem;
            color: #f5f5f5;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            color: #999;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-input {
            background: #1f1f1f;
            color: #e0e0e0;
            border: 1px solid #444;
            padding: 0.75rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #666;
            background: #2a2a2a;
        }

        .btn-primary {
            background: #333;
            color: #f5f5f5;
            border: 1px solid #555;
            padding: 0.75rem 1.5rem;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: #444;
            border-color: #666;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .success-message {
            background: #1a3a1a;
            color: #4ade80;
            padding: 0.75rem 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            border: 1px solid #2a5a2a;
            animation: fadeIn 0.4s ease-out;
        }

        .student-card {
            background: #252525;
            border: 1px solid #444;
            border-radius: 4px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            animation: slideUp 0.6s ease-out backwards;
        }

        .student-card:nth-child(1) { animation-delay: 0.1s; }
        .student-card:nth-child(2) { animation-delay: 0.2s; }
        .student-card:nth-child(3) { animation-delay: 0.3s; }
        .student-card:nth-child(4) { animation-delay: 0.4s; }

        .student-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #3a3a3a;
        }

        .student-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: #f5f5f5;
        }

        .student-info {
            font-size: 0.875rem;
            color: #888;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .student-table thead {
            background: #2a2a2a;
            border-bottom: 1px solid #444;
        }

        .student-table th {
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #f5f5f5;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .student-table tbody tr {
            border-bottom: 1px solid #2a2a2a;
            transition: all 0.2s;
        }

        .student-table tbody tr:hover {
            background: #2a2a2a;
        }

        .student-table td {
            padding: 0.75rem;
            color: #d0d0d0;
        }

        .student-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            padding-top: 1rem;
            border-top: 1px solid #3a3a3a;
        }

        .average-badge {
            background: #2a2a2a;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            border: 1px solid #444;
            font-weight: 600;
        }

        .btn-sort {
            background: #2a2a2a;
            color: #e0e0e0;
            border: 1px solid #444;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            font-size: 0.75rem;
            transition: all 0.2s;
        }

        .btn-sort:hover {
            background: #333;
            border-color: #555;
            transform: translateY(-1px);
        }

        .form-row-inline {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr auto;
            gap: 0.75rem;
            align-items: end;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .btn-small {
            background: #2a2a2a;
            color: #e0e0e0;
            border: 1px solid #444;
            padding: 0.375rem 0.75rem;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            font-size: 0.7rem;
            transition: all 0.2s;
        }

        .btn-small:hover {
            background: #333;
            border-color: #555;
        }

        .btn-danger {
            background: #3a1a1a;
            color: #f87171;
            border-color: #5a2a2a;
        }

        .btn-danger:hover {
            background: #4a2a2a;
            border-color: #6a3a3a;
        }

        .btn-delete-student {
            background: #3a1a1a;
            color: #f87171;
            border: 1px solid #5a2a2a;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            font-family: 'Courier New', monospace;
            font-size: 0.75rem;
            transition: all 0.2s;
        }

        .btn-delete-student:hover {
            background: #4a2a2a;
            border-color: #6a3a3a;
            transform: translateY(-1px);
        }

        .edit-form {
            background: #2a2a2a;
            padding: 1rem;
            border-radius: 4px;
            margin-top: 0.5rem;
            border: 1px solid #444;
            animation: fadeIn 0.3s ease-out;
        }

        .edit-form-row {
            display: grid;
            grid-template-columns: 2fr 1fr auto auto;
            gap: 0.5rem;
            align-items: center;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInDelay {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes tableRow {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @media (max-width: 768px) {
            .content {
                padding: 1.5rem 1rem 1.5rem 4rem;
            }

            .margin-line {
                left: 3rem;
            }

            table {
                font-size: 0.875rem;
            }

            th, td {
                padding: 0.75rem 0.5rem;
            }

            .notebook-holes {
                left: 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-row-inline {
                grid-template-columns: 1fr;
            }

            .student-footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .edit-form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>
                <span class="header-dot"></span>
                Student Grade Book
            </h1>
            <p class="subtitle">Academic Performance Records · # Semester</p>
        </header>

        <div class="notebook-wrapper">
            <div class="notebook-holes">
                <div class="hole"></div>
                <div class="hole"></div>
                <div class="hole"></div>
                <div class="hole"></div>
                <div class="hole"></div>
                <div class="hole"></div>
            </div>

            <div class="notebook-paper">
                <div class="margin-line"></div>
                <div class="content">
                    <form method="POST" class="input-form">
                        <h2 class="form-title">Add Subject & Grade</h2>
                        
                        <?php if ($successMessage): ?>
                            <div class="success-message"><?php echo $successMessage; ?></div>
                        <?php endif; ?>

                        <div class="form-row-inline">
                            <div class="form-group">
                                <label for="student_name">Student Name</label>
                                <input 
                                    type="text" 
                                    id="student_name" 
                                    name="student_name" 
                                    class="form-input" 
                                    placeholder="Enter student name" 
                                    list="student-names"
                                    required
                                >
                                <datalist id="student-names">
                                    <?php foreach (array_keys($students) as $studentName): ?>
                                        <option value="<?php echo htmlspecialchars($studentName); ?>">
                                    <?php endforeach; ?>
                                </datalist>
                            </div>
                            
                            <div class="form-group">
                                <label for="subject">Subject</label>
                                <input 
                                    type="text" 
                                    id="subject" 
                                    name="subject" 
                                    class="form-input" 
                                    placeholder="Enter subject" 
                                    required
                                >
                            </div>
                            
                            <div class="form-group">
                                <label for="grade">Grade (0-100)</label>
                                <input 
                                    type="number" 
                                    id="grade" 
                                    name="grade" 
                                    class="form-input" 
                                    placeholder="Grade" 
                                    min="0" 
                                    max="100" 
                                    required
                                >
                            </div>

                            <button type="submit" name="add_subject" class="btn-primary">
                                Add
                            </button>
                        </div>
                    </form>

                    <?php foreach ($students as $studentName => $subjects): ?>
                        <div class="student-card">
                            <div class="student-header">
                                <div>
                                    <div class="student-name"><?php echo htmlspecialchars($studentName); ?></div>
                                    <div class="student-info"><?php echo count($subjects); ?> subjects enrolled</div>
                                </div>
                                <form method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this student and all their grades?');">
                                    <input type="hidden" name="student_name" value="<?php echo htmlspecialchars($studentName); ?>">
                                    <button type="submit" name="delete_student" class="btn-delete-student">
                                        Delete Student
                                    </button>
                                </form>
                            </div>

                            <table class="student-table" id="table-<?php echo md5($studentName); ?>">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>Letter</th>
                                        <th style="text-align: right;">Options</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subjects as $index => $subject): ?>
                                        <tr class="grade-row-<?php echo md5($studentName . $index); ?>">
                                            <td><?php echo htmlspecialchars($subject['subject']); ?></td>
                                            <td><?php echo $subject['grade']; ?></td>
                                            <td>
                                                <span class="grade grade-<?php echo strtolower(getLetterGrade($subject['grade'])); ?>">
                                                    <?php echo getLetterGrade($subject['grade']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="action-buttons" style="justify-content: flex-end;">
                                                    <button 
                                                        type="button" 
                                                        class="btn-small" 
                                                        onclick="toggleEditForm('<?php echo md5($studentName . $index); ?>')"
                                                    >
                                                        Edit
                                                    </button>
                                                    <form method="POST" style="margin: 0; display: inline;" onsubmit="return confirm('Are you sure you want to delete this grade?');">
                                                        <input type="hidden" name="student_name" value="<?php echo htmlspecialchars($studentName); ?>">
                                                        <input type="hidden" name="grade_index" value="<?php echo $index; ?>">
                                                        <button type="submit" name="delete_grade" class="btn-small btn-danger">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr id="edit-form-<?php echo md5($studentName . $index); ?>" style="display: none;">
                                            <td colspan="4">
                                                <form method="POST" class="edit-form">
                                                    <div class="edit-form-row">
                                                        <input 
                                                            type="text" 
                                                            name="subject" 
                                                            class="form-input" 
                                                            value="<?php echo htmlspecialchars($subject['subject']); ?>"
                                                            required
                                                        >
                                                        <input 
                                                            type="number" 
                                                            name="grade" 
                                                            class="form-input" 
                                                            value="<?php echo $subject['grade']; ?>"
                                                            min="0"
                                                            max="100"
                                                            required
                                                        >
                                                        <input type="hidden" name="student_name" value="<?php echo htmlspecialchars($studentName); ?>">
                                                        <input type="hidden" name="grade_index" value="<?php echo $index; ?>">
                                                        <button type="submit" name="edit_grade" class="btn-small">
                                                            Save
                                                        </button>
                                                        <button 
                                                            type="button" 
                                                            class="btn-small" 
                                                            onclick="toggleEditForm('<?php echo md5($studentName . $index); ?>')"
                                                        >
                                                            Cancel
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>

                            <div class="student-footer">
                                <div class="average-badge">
                                    Average: <?php echo calculateAverage($subjects); ?>%
                                    (<?php echo getLetterGrade(calculateAverage($subjects)); ?>)
                                </div>
                                <button 
                                    class="btn-sort" 
                                    onclick="sortTable('<?php echo md5($studentName); ?>')"
                                >
                                    Sort Grades
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (empty($students)): ?>
                        <div style="text-align: center; padding: 3rem; color: #888;">
                            <p>No students added yet. Use the form above to add your first student.</p>
                        </div>
                    <?php endif; ?>

                    <div class="footer">
                        Laboratory Assignment · Student Grade Management System · <?php echo date('Y'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleEditForm(id) {
            const editRow = document.getElementById('edit-form-' + id);
            if (editRow.style.display === 'none') {
                editRow.style.display = 'table-row';
            } else {
                editRow.style.display = 'none';
            }
        }

        function sortTable(tableId) {
            const table = document.getElementById('table-' + tableId);
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr')).filter(row => !row.id.startsWith('edit-form-'));
            
            const sortedRows = rows.sort((a, b) => {
                const gradeA = parseInt(a.cells[1].textContent);
                const gradeB = parseInt(b.cells[1].textContent);
                
                if (table.dataset.sorted === 'desc') {
                    return gradeA - gradeB;
                } else {
                    return gradeB - gradeA;
                }
            });
            
            table.dataset.sorted = table.dataset.sorted === 'desc' ? 'asc' : 'desc';
            
            tbody.innerHTML = '';
            sortedRows.forEach(row => {
                tbody.appendChild(row);
                const editFormId = row.className.match(/grade-row-([\w\d]+)/)[1];
                const editForm = document.getElementById('edit-form-' + editFormId);
                if (editForm) {
                    tbody.appendChild(editForm);
                }
            });
        }
    </script>
</body>
</html>
