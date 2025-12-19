@extends('layouts.app')

@section('content')

<style>
*{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%;font-family:'Inter',sans-serif}
body{background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 50%, #000000 100%);}
nav,header,.navbar{display:none!important}

/* Layout */
.login-wrapper{
    min-height:100vh;
    display:grid;
    grid-template-columns:1fr 1fr;
}

/* Left Side */
.login-left{
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:60px;
    background: linear-gradient(135deg, #7c3aed 0%, #8b5cf6 50%, #a855f7 100%);
    color:#fff;
    text-align:center;
    overflow: hidden;
}
.login-left::before{
    content:"";
    position:absolute;
    inset:0;
    background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 70%);
}
.login-left::after{
    content:"";
    position:absolute;
    inset:0;
    background:url('https://www.transparenttextures.com/patterns/cubes.png');
    opacity:.1;
}
.left-content{
    position:relative;
    max-width:420px;
    z-index: 2;
}
.left-content h1{
    font-size:38px;
    font-weight:800;
    margin-bottom:20px;
    letter-spacing:1px;
    background: linear-gradient(135deg, #ffffff 0%, #d8b4fe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.left-content p{
    font-size:16px;
    opacity:.9;
    line-height:1.6;
    color: #e2e8f0;
}

/* Floating elements */
.floating{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.1);
    filter:blur(40px);
    z-index:1;
}
.floating-1{
    width:200px;height:200px;
    top:20%;left:10%;
    animation:float 15s infinite ease-in-out;
}
.floating-2{
    width:150px;height:150px;
    bottom:30%;right:15%;
    animation:float 20s infinite ease-in-out reverse;
}
@keyframes float{
    0%,100%{transform:translateY(0) rotate(0deg)}
    50%{transform:translateY(-30px) rotate(180deg)}
}

/* Right Side */
.login-right{
    display:flex;
    align-items:center;
    justify-content:center;
    background: #0f172a;
    position: relative;
    overflow: hidden;
}
.login-right::before{
    content:"";
    position:absolute;
    inset:0;
    background: radial-gradient(circle at 80% 20%, rgba(139, 92, 246, 0.1) 0%, transparent 50%);
}

/* Card */
.login-card{
    width:100%;
    max-width:420px;
    padding:42px 36px;
    border-radius:22px;
    background: rgba(30, 27, 75, 0.7);
    backdrop-filter:blur(18px);
    border: 1px solid rgba(139, 92, 246, 0.3);
    box-shadow:0 25px 50px rgba(0,0,0,.5);
    color:#fff;
    animation:slideIn .6s ease;
    text-align:center;
    position: relative;
    z-index: 2;
}

@keyframes slideIn{
    from{opacity:0;transform:translateY(30px)}
    to{opacity:1;transform:none}
}

/* Header */
.login-header{text-align:center;margin-bottom:30px}
.logo{
    width:70px;height:70px;
    margin:0 auto 15px;
    border-radius:20px;
    background: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%);
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:900;
    font-size:26px;
    color:#ffffff;
    box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
}
.login-header h2{
    font-size:24px;
    font-weight:700;
    background: linear-gradient(135deg, #ffffff 0%, #d8b4fe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.login-header span{
    font-size:13px;
    color: #cbd5e1;
}

/* Form */
.login-form{
    display:flex;
    flex-direction:column;
    gap:18px;
}
.input-group{
    display:flex;
    align-items:center;
    background:rgba(255,255,255,.08);
    border-radius:16px;
    padding:15px 18px;
    border: 1px solid rgba(139, 92, 246, 0.2);
    transition: all 0.3s ease;
}
.input-group:focus-within{
    border-color: #a855f7;
    background: rgba(255,255,255,.12);
    box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.1);
}
.input-group i{
    margin-right:12px;
    color:#d8b4fe;
    font-size: 18px;
}
.input-group input{
    background:none;
    border:none;
    outline:none;
    color:#fff;
    width:100%;
    font-size:15px
}
.input-group input::placeholder{
    color: #94a3b8;
}

/* Options */
.options{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:13px;
    color: #94a3b8;
}
.options label{
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}
.options input[type="checkbox"]{
    width: 16px;
    height: 16px;
    accent-color: #a855f7;
}
.options a{
    color:#d8b4fe;
    text-decoration:none;
    transition: color 0.3s ease;
}
.options a:hover{
    color: #ffffff;
}

/* Button */
.login-btn{
    margin-top:10px;
    padding:15px;
    border:none;
    border-radius:16px;
    font-size:15px;
    font-weight:700;
    color:#ffffff;
    background: linear-gradient(135deg, #a855f7 0%, #7c3aed 100%);
    cursor:pointer;
    transition:.3s;
    position: relative;
    overflow: hidden;
}
.login-btn::before{
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: 0.5s;
}
.login-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 15px 25px rgba(168, 85, 247, 0.4);
}
.login-btn:hover::before{
    left: 100%;
}

/* Footer */
.login-footer{
    margin-top:25px;
    text-align:center;
    font-size:12px;
    color: #64748b;
}

/* Additional Links */
.additional-links{
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
    color: #94a3b8;
}
.additional-links a{
    color: #d8b4fe;
    text-decoration: none;
    margin: 0 8px;
    transition: color 0.3s ease;
}
.additional-links a:hover{
    color: #ffffff;
}

/* Responsive */
@media(max-width:900px){
    .login-wrapper{grid-template-columns:1fr}
    .login-left{display:none}
    .login-right{
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
    }
}

@media(max-width:480px){
    .login-card{
        padding: 32px 24px;
        margin: 20px;
    }
    .login-left{padding:40px}
    .left-content h1{font-size:30px}
}
</style>

<div class="login-wrapper">

    <!-- Left Info Panel -->
    <div class="login-left">
        <div class="floating floating-1"></div>
        <div class="floating floating-2"></div>
        <div class="left-content">
            <h1>STUDENT ATTENDANCE</h1>
            <p>
                Smart Attendance Management System for institutes in Sri Lanka.
                Manage students, lecturers, and attendance securely from one platform.
            </p>
        </div>
    </div>

    <!-- Right Login -->
    <div class="login-right">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">SA</div>
                <h2>Welcome Back</h2>
                <span>Sign in to continue</span>
            </div>

            <form method="POST" action="/login" class="login-form">
                @csrf

                <div class="input-group">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="Email address" required>
                </div>

                <div class="input-group">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="#">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">Sign In</button>
            </form>

            <div class="additional-links">
                <a href="#">Create Account</a>
                <span>•</span>
                <a href="#">Help Center</a>
            </div>

            <div class="login-footer">
                © {{ date('Y') }} Student Attendance System
            </div>
        </div>
    </div>

</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<script>
    // Add some interactive effects
    document.addEventListener('DOMContentLoaded', function() {
        // Focus effects for inputs
        const inputs = document.querySelectorAll('.input-group input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });

        // Button ripple effect
        const button = document.querySelector('.login-btn');
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.3);
                width: ${size}px;
                height: ${size}px;
                top: ${y}px;
                left: ${x}px;
                transform: scale(0);
                animation: ripple 0.6s linear;
            `;
            
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });

        // Add CSS for ripple animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    });
</script>
@endsection