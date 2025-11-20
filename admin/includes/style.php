<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fc;
        transition: margin-left 0.3s ease; 
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 250px;
        background-color: #212529;
        z-index: 1000;
        transition: all 0.3s ease; 
        overflow-y: auto;
    }

 
    .sidebar .sidebar-header {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #495057;
    }

    .sidebar .brand {
        color: #fff;
        font-size: 1.5rem;
        font-weight: bold;
        display: flex;
        align-items: center;
    }

    .sidebar .brand i {
        margin-right: 10px;
    }

    .toggle-btn {
        background: none;
        border: none;
        color: #adb5bd;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0;
        line-height: 1;
    }
    .toggle-btn:hover {
        color: #fff;
    }

    .sidebar .nav-link {
        color: #adb5bd;
        padding: 12px 20px;
        border-radius: 5px;
        margin: 5px 15px;
        transition: all 0.2s;
        display: flex;
        align-items: center;
    }
    .sidebar .nav-link i {
        margin-right: 10px;
    }
    .sidebar .nav-link:hover {
        color: #fff;
        background-color: #0d6efd;
    }
    .sidebar .nav-link.active {
        color: #fff;
        background-color: #0d6efd;
    }

    body.sidebar-collapsed .sidebar {
        width: 80px;
    }
    body.sidebar-collapsed .sidebar .brand span,
    body.sidebar-collapsed .sidebar .nav-link span {
        display: none; 
    }
    body.sidebar-collapsed .sidebar .brand {
        justify-content: center; 
    }
    body.sidebar-collapsed .sidebar .nav-link {
        text-align: center;
        margin: 5px 10px;
    }
    body.sidebar-collapsed .sidebar .nav-link i {
        margin-right: 0; 
    }

    .main-content {
        margin-left: 250px;
        padding: 20px;
        transition: margin-left 0.3s ease;
    }

    body.sidebar-collapsed .main-content {
        margin-left: 80px;
    }

    .top-bar {
        background-color: #fff;
        padding: 15px 20px;
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .stat-card {
        border-left: 4px solid;
        box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,.075);
    }
    .stat-card.primary { border-left-color: #0d6efd; }
    .stat-card.success { border-left-color: #198754; }
    .stat-card.info { border-left-color: #0dcaf0; }
    .stat-card.warning { border-left-color: #ffc107; }
</style>