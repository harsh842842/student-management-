
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management System</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f6fb;
    color: #202943;
}

/* Sidebar */
.sidebar {
    width: 245px;
    height: 100vh;
    background: #17213c;
    color: white;
    position: fixed;
    top: 0;
    left: 0;
    padding: 30px 20px;
}

.sidebar h2 {
    margin-bottom: 45px;
    font-size: 23px;
}

.menu-title {
    font-size: 11px;
    color: #8d9ab7;
    margin-bottom: 15px;
    letter-spacing: 2px;
}

.sidebar a {
    display: block;
    text-decoration: none;
    color: #bdc8dc;
    padding: 14px;
    border-radius: 9px;
    margin-bottom: 10px;
    transition: 0.3s;
}

.sidebar a:hover,
.sidebar a.active {
    background: #4057df;
    color: white;
}

.sidebar-bottom {
    position: absolute;
    bottom: 25px;
    font-size: 12px;
    color: #8d9ab7;
}

/* Main Content */
.main-content {
    margin-left: 245px;
    padding: 35px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    gap: 15px;
}

.topbar h1 {
    font-size: 28px;
    margin-bottom: 8px;
}

.topbar p,
.table-header p {
    color: #8992a7;
    font-size: 14px;
}

.admin {
    background: white;
    padding: 12px 20px;
    border-radius: 10px;
    box-shadow: 0 3px 15px #17213c0d;
}

/* Statistics */
.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 5px 20px #17213c08;
}

.stat-card span {
    color: #8992a7;
    font-size: 14px;
}

.stat-card h2 {
    margin-top: 15px;
    font-size: 27px;
}

.online {
    color: #16a36a;
}

/* Panels */
.panel {
    background: white;
    padding: 28px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 5px 20px #17213c08;
}

.panel h2 {
    font-size: 20px;
    margin-bottom: 22px;
}

/* Form */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.field label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 9px;
}

.field input,
.field select {
    width: 100%;
    padding: 13px;
    border: 1px solid #dce1eb;
    border-radius: 8px;
    outline: none;
    font-size: 14px;
    background: white;
}

.field input:focus,
.field select:focus,
#search:focus {
    border-color: #4057df;
    box-shadow: 0 0 0 3px #4057df18;
}

.form-actions {
    margin-top: 22px;
    display: flex;
    gap: 12px;
}

button {
    cursor: pointer;
    border: none;
    border-radius: 7px;
    padding: 11px 17px;
    font-weight: bold;
    transition: 0.2s;
}

button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-primary {
    background: #4057df;
    color: white;
}

.btn-primary:hover {
    background: #2d43bd;
}

.btn-secondary {
    background: #e9edf5;
    color: #34405d;
}

/* Student Table */
.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    gap: 15px;
}

.table-header h2 {
    margin-bottom: 7px;
}

#search {
    padding: 12px;
    width: 260px;
    border: 1px solid #dce1eb;
    border-radius: 8px;
    outline: none;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

th {
    background: #f5f7fc;
    text-align: left;
    color: #69758f;
    font-size: 12px;
    padding: 15px;
}

td {
    padding: 16px 15px;
    border-bottom: 1px solid #edf0f5;
    font-size: 13px;
}

.course-badge {
    background: #edf0ff;
    color: #4057df;
    padding: 7px 10px;
    border-radius: 6px;
    white-space: nowrap;
}

.btn-edit {
    background: #e8efff;
    color: #3158c9;
    margin-right: 5px;
}

.btn-delete {
    background: #ffebeb;
    color: #db3e3e;
}

.btn-edit:hover,
.btn-delete:hover {
    opacity: 0.75;
}

/* Messages */
.success-message,
.error-message {
    margin-top: 15px;
    padding: 12px;
    border-radius: 7px;
    font-size: 14px;
}

.success-message {
    background: #e4f8ed;
    color: #16834b;
}

.error-message {
    background: #ffebeb;
    color: #d32f2f;
}

#emptyMessage {
    display: none;
    text-align: center;
    padding: 25px;
    color: #8992a7;
}

footer {
    text-align: center;
    color: #8992a7;
    padding: 20px;
    font-size: 13px;
}

/* Responsive */
@media (max-width: 900px) {
    .sidebar {
        width: 190px;
    }

    .main-content {
        margin-left: 190px;
        padding: 20px;
    }

    .stats {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 650px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 18px;
    }

    .sidebar h2 {
        margin-bottom: 15px;
    }

    .sidebar-bottom {
        display: none;
    }

    .main-content {
        margin-left: 0;
        padding: 15px;
    }

    .stats,
    .form-grid {
        grid-template-columns: 1fr;
    }

    .topbar,
    .table-header {
        align-items: flex-start;
        flex-direction: column;
    }

    #search {
        width: 100%;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <h2>🎓 EduManage</h2>

    <p class="menu-title">MAIN MENU</p>

    <a href="#" class="active">📊 Dashboard</a>
    <a href="#student-form">➕ Add Student</a>
    <a href="#student-list">👨‍🎓 Students</a>

    <div class="sidebar-bottom">
        © 2026 EduManage
    </div>

</aside>

<!-- MAIN CONTENT -->
<main class="main-content">

    <!-- TOPBAR -->
    <header class="topbar">

        <div>
            <h1>Student Dashboard</h1>
            <p>Manage your students and records.</p>
        </div>

        <div class="admin">👤 Admin</div>

    </header>

    <!-- STATISTICS -->
    <section class="stats">

        <div class="stat-card">
            <span>Total Students</span>
            <h2 id="totalStudents">0</h2>
        </div>

        <div class="stat-card">
            <span>Active Students</span>
            <h2 id="activeStudents" class="online">0</h2>
        </div>

        <div class="stat-card">
            <span>Available Courses</span>
            <h2 id="totalCourses">0</h2>
        </div>

    </section>

    <!-- STUDENT FORM -->
    <section class="panel" id="student-form">

        <h2 id="formTitle">➕ Add New Student</h2>

        <form id="studentForm">

            <input type="hidden" id="studentId">

            <div class="form-grid">

                <div class="field">
                    <label>Full Name</label>
                    <input type="text" id="name"
                    placeholder="Enter student name" required>
                </div>

                <div class="field">
                    <label>Email Address</label>
                    <input type="email" id="email"
                    placeholder="Enter email" required>
                </div>

                <div class="field">
                    <label>Phone Number</label>
                    <input type="tel" id="phone"
                    placeholder="Enter 10 digit phone number"
                    pattern="[0-9]{10}" maxlength="10" required>
                </div>

                <div class="field">
                    <label>Course</label>

                    <select id="course" required>
                        <option value="">Select Course</option>
                        <option>Computer Science</option>
                        <option>Information Technology</option>
                        <option>Data Science</option>
                        <option>Cyber Security</option>
                        <option>AI & ML</option>
                    </select>

                </div>

            </div>

            <div class="form-actions">

                <button type="submit" class="btn-primary" id="submitBtn">
                    Add Student
                </button>

                <button type="reset" class="btn-secondary" id="resetBtn">
                    Clear
                </button>

            </div>

            <div id="message"></div>

        </form>

    </section>

    <!-- STUDENT TABLE -->
    <section class="panel" id="student-list">

        <div class="table-header">

            <div>
                <h2>👨‍🎓 Student Records</h2>
                <p>View, search, edit and delete students.</p>
            </div>

            <input type="search" id="search"
            placeholder="🔍 Search students...">

        </div>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="studentTable"></tbody>

            </table>

            <p id="emptyMessage">No students found.</p>

        </div>

    </section>

    <footer>
        Student Management System © 2026
    </footer>

</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- JAVASCRIPT -->
<script>
const form = document.getElementById("studentForm");
const table = document.getElementById("studentTable");
const search = document.getElementById("search");

const nameInput = document.getElementById("name");
const emailInput = document.getElementById("email");
const phoneInput = document.getElementById("phone");
const courseInput = document.getElementById("course");
const studentId = document.getElementById("studentId");
let students = [];

// Show messages
function showMessage(message, type) {

    const box = document.getElementById("message");

    box.className = type + "-message";
    box.textContent = message;

    setTimeout(() => {
        box.textContent = "";
        box.className = "";
    }, 2500);
}

// Display students
function displayStudents(data = students) {

    table.innerHTML = "";

    document.getElementById("emptyMessage").style.display =
        data.length === 0 ? "block" : "none";

    data.forEach(student => {
        student.id = Number(student.id);

        const row = document.createElement("tr");

        const values = [
            student.id,
            student.name,
            student.email,
            student.phone,
            student.course
        ];

        values.forEach((value, index) => {

            const td = document.createElement("td");

            if (index === 4) {

                const badge = document.createElement("span");

                badge.className = "course-badge";
                badge.textContent = value;

                td.appendChild(badge);

            } else {

                td.textContent = value;

            }

            row.appendChild(td);

        });

        const action = document.createElement("td");

        const edit = document.createElement("button");

        edit.textContent = "Edit";
        edit.className = "btn-edit";

        edit.onclick = () => editStudent(student.id);

        const remove = document.createElement("button");

        remove.textContent = "Delete";
        remove.className = "btn-delete";

        remove.onclick = () => deleteStudent(student.id);

        action.append(edit, remove);

        row.appendChild(action);

        table.appendChild(row);

    });

    updateStats();
}

// Add / Update student
form.addEventListener("submit", function(e) {
    e.preventDefault();

    const id = studentId.value;
    const payload = {
        id: id,
        name: nameInput.value.trim(),
        email: emailInput.value.trim(),
        phone: phoneInput.value.trim(),
        course: courseInput.value
    };
    const endpoint = id ? "update.php" : "insert.php";
    const submitButton = document.getElementById("submitBtn");

    submitButton.disabled = true;

    $.ajax({
        url: endpoint,
        method: "POST",
        dataType: "json",
        data: payload
    }).done(function(response) {
        showMessage(response.message, "success");
        resetForm();
        loadStudents();
    }).fail(function(xhr) {
        const response = xhr.responseJSON;
        showMessage(response?.message || "Unable to save student.", "error");
    }).always(function() {
        submitButton.disabled = false;
    });
});

// Edit student
function editStudent(id) {

    const student = students.find(s => s.id === id);

    if (!student) return;

    studentId.value = student.id;

    nameInput.value = student.name;

    emailInput.value = student.email;

    phoneInput.value = student.phone;

    courseInput.value = student.course;

    document.getElementById("formTitle").textContent =
        "✏️ Edit Student";

    document.getElementById("submitBtn").textContent =
        "Update Student";

    document.getElementById("student-form").scrollIntoView({
        behavior: "smooth"
    });

}

// Delete student
function deleteStudent(id) {

    if (!confirm("Are you sure you want to delete this student?")) {
        return;
    }

    $.ajax({
        url: "delete.php",
        method: "POST",
        dataType: "json",
        data: { id: id }
    }).done(function(response) {
        showMessage(response.message, "success");
        loadStudents();
    }).fail(function(xhr) {
        const response = xhr.responseJSON;
        showMessage(response?.message || "Unable to delete student.", "error");
    });
}

// Search students
search.addEventListener("input", function() {
    const keyword = this.value.trim();

    $.ajax({
        url: "search.php",
        method: "GET",
        dataType: "json",
        data: { search: keyword }
    }).done(function(response) {
        students = response.students;
        displayStudents(students);
    }).fail(function() {
        showMessage("Unable to search students.", "error");
    });
});

// Update dashboard statistics
function updateStats() {

    document.getElementById("totalStudents").textContent =
        students.length;

    document.getElementById("activeStudents").textContent =
        students.length;

    const courses = new Set(
        students.map(s => s.course)
    );

    document.getElementById("totalCourses").textContent =
        courses.size;

}

function resetForm() {
    form.reset();
    studentId.value = "";
    document.getElementById("formTitle").textContent =
        "➕ Add New Student";
    document.getElementById("submitBtn").textContent =
        "Add Student";
}

// Reset form
document.getElementById("resetBtn").addEventListener("click", resetForm);

function loadStudents() {
    $.ajax({
        url: "fetch.php",
        method: "GET",
        dataType: "json"
    }).done(function(response) {
        students = response.students;
        displayStudents(students);
    }).fail(function(xhr) {
        const response = xhr.responseJSON;
        showMessage(response?.message || "Unable to load students.", "error");
    });
}

// Initial load
loadStudents();

</script>

</body>
</html>
