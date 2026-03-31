<?php
session_start();
ob_start();
require '../db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Workspace</title>
    <!-- Use Poppins or Inter as requested -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --bg-color: #f8fafc; /* Minimalist off-white */
            --text-main: #334155; /* Modern dark grey */
            --bg-dark: #00223B; /* Navy Blue */
            --accent: #028BEF; /* Luxury Blue Accent */
            --accent-hover: #1e75c5;
            --accent-light: #60A7F6;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.5);
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.5);
        }
        
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: var(--bg-color); 
            color: var(--text-main);
        }
        
        /* Glassmorphism Sidebar */
        .sidebar { 
            min-height: 100vh; 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-right: 1px solid var(--glass-border);
            box-shadow: 2px 0 20px rgba(0,0,0,0.02);
            z-index: 1000;
        }
        .sidebar .logo-text {
            color: var(--accent);
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        .sidebar-heading { 
            padding: 25px 20px; 
            border-bottom: 1px solid rgba(0,0,0,0.05); 
            margin-bottom: 20px; 
        }
        .sidebar a { 
            color: #64748b; 
            text-decoration: none; 
            padding: 12px 20px; 
            display: flex; 
            align-items: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
            border-radius: 0 25px 25px 0;
            margin-right: 15px;
            font-weight: 500;
        }
        .sidebar a:hover, .sidebar a.active { 
            color: var(--accent); 
            background: rgba(16, 185, 129, 0.1); 
        }
        
        /* Main Content */
        .main-content { padding: 30px 40px; }
        
        /* Top Navigation (Glass) */
        .top-nav {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.03);
            margin-bottom: 30px;
        }
        
        /* Bento Box Cards */
        .card { 
            background: white;
            border: 1px solid rgba(0,0,0,0.04); 
            border-radius: 20px; 
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.02); 
            margin-bottom: 25px; 
            transition: transform 0.3s;
        }
        .card-header { 
            background: transparent; 
            border-bottom: 1px solid rgba(0,0,0,0.05); 
            padding: 20px 25px;
            font-weight: 600; 
            color: var(--text-main); 
        }
        .card-body { padding: 25px; }
        
        /* Form & Buttons */
        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            background: #fdfdfd;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(2, 139, 239, 0.15);
        }
        .btn-primary { 
            background-color: var(--accent); 
            border: none; 
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
        }
        .btn-primary:hover { 
            background-color: var(--bg-dark); 
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 34, 59, 0.3);
        }
        
        /* Tables */
        .table { color: var(--text-main); }
        .table-light { background-color: #f8fafc; }
        .table > :not(caption) > * > * { border-bottom-color: #f1f5f9; padding: 15px; }
        .table-action-icons a { color: #94a3b8; text-decoration: none; margin-right: 15px; font-size: 1.1rem; transition: 0.2s; }
        .table-action-icons a:hover { color: var(--accent); }
        .table-action-icons a.text-danger:hover { color: #ef4444 !important; }
        
        /* Modern Utilities */
        .badge-accent { background-color: rgba(2, 139, 239, 0.1); color: var(--accent); border-radius: 20px; padding: 6px 12px; font-weight: 500;}
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar d-none d-md-block position-fixed h-100">
                <div class="sidebar-heading">
                    <span class="logo-text">VN. Workspace</span>
                </div>
                <div class="list-group list-group-flush mt-2">
                    <a href="index.php"><i class="bi bi-grid-1x2 me-3"></i> Dashboard</a>
                    <a href="hero.php"><i class="bi bi-stars me-3"></i> Hero Section</a>
                    <a href="about.php"><i class="bi bi-person-badge me-3"></i> About Me</a>
                    <a href="experiences.php"><i class="bi bi-lightning-charge me-3"></i> Kegiatan</a>
                    <a href="certificates.php"><i class="bi bi-award me-3"></i> Certificates</a>
                    <div class="mt-5 border-top pt-3 mx-3"></div>
                    <a href="logout.php" style="color: #ef4444;"><i class="bi bi-box-arrow-left me-3"></i> Logout</a>
                </div>
            </div>
            
            <!-- Main Content Margin Adjustment for Fixed Sidebar -->
            <div class="col-md-10 offset-md-2 main-content">
                <nav class="navbar navbar-expand-lg top-nav p-3 px-4">
                    <div class="container-fluid">
                        <span class="navbar-brand mb-0 h5 fw-bold d-md-none">Menu</span>
                        <div class="ms-auto d-flex align-items-center">
                            <span class="me-3 fw-medium text-muted">Hi, Admin</span>
                            <a href="../index.php" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-browser-edge me-1"></i> Preview Site</a>
                        </div>
                    </div>
                </nav>
