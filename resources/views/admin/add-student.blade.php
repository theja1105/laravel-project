@extends('layouts.app')

@section('content')

<style>
:root{
    --purple:#8b5cf6;
    --purple-dark:#6d28d9;
    --black:#0b0616;

    --glass:rgba(255,255,255,0.08);
    --border:rgba(255,255,255,0.18);

    --text:#ffffff;
    --muted:#cbd5f5;

    --success:#22c55e;
    --error:#ef4444;
}

body{
    font-family:'Inter',sans-serif;
    background:
        radial-gradient(circle at top right,#4c1d95 0%,transparent 45%),
        radial-gradient(circle at bottom left,#2e1065 0%,transparent 45%),
        linear-gradient(180deg,#0b0616,#05020c);
    color:var(--text);
    min-height:100vh;
}

.admin-wrapper{
    max-width:1050px;
    margin:auto;
    padding:55px 22px;
}

/* Top Bar */
.top-bar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}

.top-bar h1{
    font-size:34px;
    font-weight:900;
}

.back-btn{
    padding:12px 22px;
    border-radius:14px;
    background:linear-gradient(135deg,#a78bfa,#8b5cf6);
    color:#0b0616;
    font-weight:800;
    text-decoration:none;
    transition:.3s;
}

.back-btn:hover{
    transform:scale(1.08);
}

/* Glass Card */
.glass-card{
    background:var(--glass);
    border:1px solid var(--border);
    border-radius:28px;
    padding:45px;
    backdrop-filter:blur(18px);
    box-shadow:0 40px 90px rgba(0,0,0,.75);
}

/* Header */
.form-header{
    display:flex;
    align-items:center;
    gap:18px;
    margin-bottom:35px;
}

.form-icon{
    width:68px;
    height:68px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:30px;
    background:linear-gradient(135deg,#a78bfa,#6d28d9);
    color:#0b0616;
}

.form-header h3{
    font-size:26px;
    font-weight:800;
}

/* Form Grid */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:22px;
}

.form-full{
    grid-column:1 / -1;
}

/* Inputs */
.input-dark,
.select-dark{
    width:100%;
    padding:15px 16px;
    border-radius:14px;
    background:rgba(0,0,0,.4);
    border:1px solid var(--border);
    color:#fff;
    outline:none;
    transition:.25s;
}

.input-dark::placeholder{
    color:#a5b4fc;
}

.input-dark:focus,
.select-dark:focus{
    border-color:#a78bfa;
    box-shadow:0 0 0 3px rgba(139,92,246,.25);
}

/* Labels */
.form-label{
    font-size:14px;
    font-weight:600;
    color:var(--muted);
    margin-bottom:6px;
    display:block;
}

/* Button */
.submit-btn{
    margin-top:35px;
    width:100%;
    padding:16px;
    border:none;
    border-radius:18px;
    background:linear-gradient(135deg,#a78bfa,#8b5cf6);
    color:#0b0616;
    font-weight:900;
    font-size:15px;
    cursor:pointer;
    transition:.35s;
}

.submit-btn:hover{
    transform:translateY(-4px);
    box-shadow:0 25px 60px rgba(0,0,0,.7);
}

/* Flash */
.flash{
    padding:14px 18px;
    border-radius:14px;
    margin-bottom:20px;
    font-weight:700;
}

.flash.success{background:var(--success); color:#022c22;}
.flash.error{background:var(--error); color:#fff;}
.flash ul{margin:0; padding-left:18px;}
</style>

<div class="admin-wrapper">

    <!-- Top -->
    <div class="top-bar">
        <h1>Add Student</h1>
        <!-- BACK TO DASHBOARD -->
        <a href="{{ route('admin.dashboard') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i> Dashboard
        </a>
    </div>

    <!-- Flash -->
    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="flash error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="glass-card">

        <div class="form-header">
            <div class="form-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <h3>Student Registration</h3>
        </div>

        <form method="POST" action="{{ route('admin.add-student') }}">
            @csrf

            <div class="form-grid">

                <div>
                    <label class="form-label">Full Name</label>
                    <input class="input-dark" name="name" placeholder="Full Name" required>
                </div>

                <div>
                    <label class="form-label">Email</label>
                    <input class="input-dark" type="email" name="email" placeholder="Email Address" required>
                </div>

                <div>
                    <label class="form-label">Student ID</label>
                    <input class="input-dark" name="student_id" placeholder="STU001">
                </div>

                <div>
                    <label class="form-label">Password</label>
                    <input class="input-dark" type="password" name="password" placeholder="Password" required>
                </div>

                <div class="form-full">
                    <label class="form-label">Confirm Password</label>
                    <input class="input-dark" type="password" name="password_confirmation" placeholder="Confirm Password" required>
                </div>

                <div class="form-full">
                    <label class="form-label">Enroll Courses</label>
                    <select class="select-dark" name="courses[]" multiple size="5">
                        @foreach(\App\Models\Course::all() as $course)
                            <option value="{{ $course->id }}">
                                {{ $course->name }} ({{ $course->code }})
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <button class="submit-btn">
                <i class="bi bi-person-plus"></i> Add Student
            </button>

        </form>

    </div>

</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.flash').forEach(msg => {
        setTimeout(() => {
            msg.style.opacity = '0';
            msg.style.transform = 'translateY(-15px)';
            setTimeout(() => msg.remove(), 400);
        }, 4000);
    });
});
</script>

@endsection
