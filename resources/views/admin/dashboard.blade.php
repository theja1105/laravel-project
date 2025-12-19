@extends('layouts.app')

@section('content')

<style>
:root{
    --primary:#7c3aed;
    --primary-dark:#5b21b6;
    --accent:#a78bfa;

    --bg-main:#0d061f;
    --bg-panel:#140a2e;

    --border:rgba(255,255,255,0.15);
    --text-main:#ffffff;
    --text-muted:#c7c7d1;
}

body{
    font-family:'Inter',sans-serif;
    background:linear-gradient(160deg,#0d061f,#06020f);
    color:var(--text-main);
    min-height:100vh;
}

/* Main Layout */
.admin-layout{
    max-width:1350px;
    margin:auto;
    padding:50px 25px;
    display:grid;
    grid-template-columns:1fr 2fr;
    gap:40px;
}

/* Left Panel */
.admin-info{
    background:linear-gradient(180deg,var(--primary-dark),var(--primary));
    border-radius:28px;
    padding:45px 40px;
    box-shadow:0 40px 90px rgba(0,0,0,.65);
    position:relative;
    overflow:hidden;
}

.admin-info::after{
    content:"";
    position:absolute;
    inset:0;
    background:url('https://www.transparenttextures.com/patterns/diagmonds-light.png');
    opacity:.12;
}

.admin-info-content{
    position:relative;
}

.admin-info h1{
    font-size:36px;
    font-weight:900;
    margin-bottom:15px;
}

.admin-info p{
    font-size:15px;
    line-height:1.7;
    opacity:.9;
}

/* Right Panel */
.admin-actions{
    background:var(--bg-panel);
    border-radius:28px;
    padding:45px;
    border:1px solid var(--border);
    box-shadow:0 40px 80px rgba(0,0,0,.7);
}

/* Action Item */
.action-item{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:30px;
    border-radius:22px;
    background:rgba(255,255,255,0.05);
    border:1px solid var(--border);
    margin-bottom:30px;
    transition:.4s ease;
}

.action-item:last-child{
    margin-bottom:0;
}

.action-item:hover{
    transform:translateY(-8px);
    background:rgba(255,255,255,0.08);
}

/* Icon */
.action-left{
    display:flex;
    align-items:center;
    gap:22px;
}

.action-icon{
    width:70px;
    height:70px;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:32px;
    color:#0d061f;
}

.student-icon{
    background:linear-gradient(135deg,#c4b5fd,#7c3aed);
}

.lecturer-icon{
    background:linear-gradient(135deg,#a78bfa,#5b21b6);
}

/* Text */
.action-text h3{
    font-size:22px;
    font-weight:800;
    margin-bottom:8px;
}

.action-text p{
    font-size:14px;
    color:var(--text-muted);
}

/* Button */
.action-btn{
    padding:14px 32px;
    border-radius:18px;
    background:linear-gradient(135deg,#c4b5fd,#7c3aed);
    color:#0d061f;
    font-weight:800;
    text-decoration:none;
    transition:.35s;
}

.action-btn:hover{
    transform:scale(1.1);
    box-shadow:0 20px 45px rgba(0,0,0,.6);
}
</style>

<div class="admin-layout">

    <!-- Left Info Panel -->
    <div class="admin-info">
        <div class="admin-info-content">
            <h1>Admin Panel</h1>
            <p>
                Manage students and lecturers efficiently from one place.
                Use the tools on the right to control academic operations,
                registrations and assignments.
            </p>
        </div>
    </div>

    <!-- Right Actions -->
    <div class="admin-actions">

        <!-- Add Student -->
        <div class="action-item">
            <div class="action-left">
                <div class="action-icon student-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div class="action-text">
                    <h3>Add Student</h3>
                    <p>Create student accounts and enroll them into courses</p>
                </div>
            </div>
            <a href="{{ route('admin.add-student-page') }}" class="action-btn">
                Open
            </a>
        </div>

        <!-- Add Lecturer -->
        <div class="action-item">
            <div class="action-left">
                <div class="action-icon lecturer-icon">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div class="action-text">
                    <h3>Add Lecturer</h3>
                    <p>Add lecturers and assign subjects or courses</p>
                </div>
            </div>
            <a href="{{ route('admin.add-lecturer-page') }}" class="action-btn">
                Open
            </a>
        </div>

    </div>

</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
@endsection
