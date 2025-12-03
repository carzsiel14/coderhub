<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - CoderHub</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #FFD700;           /* Golden Yellow */
            --primary-hover: #e6c300;           /* Darker Gold */
            --light-bg: #f8f9fa;               /* Light Gray */
            --text-color: #212529;             /* Dark Text */
            --element-bg: #ffffff;             /* White */
            --border-color: #dee2e6;           /* Border */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-color);
            font-size: 0.95rem;
        }
        
        #sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 999;
            background: var(--element-bg);
            padding-top: 0;
            transition: all 0.3s;
            border-right: 3px solid var(--primary-color);
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
        }
        
        #sidebar.active {
            margin-left: -250px;
        }
        
        #content {
            margin-left: 250px;
            padding: 30px;
            transition: all 0.3s;
        }
        
        #content.active {
            margin-left: 0;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
            margin-bottom: 20px;
        }
        
        #sidebar .sidebar-header img {
            height: 60px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }
        
        #sidebar ul.components {
            padding: 0;
        }

        #sidebar ul li a {
            padding: 15px 20px;
            font-size: 1em;
            display: block;
            color: var(--text-color);
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        
        #sidebar ul li a:hover {
            color: var(--text-color);
            background: var(--light-bg);
            border-left-color: var(--primary-color);
            padding-left: 25px;
        }

        #sidebar ul li.active > a, a[aria-expanded="true"] {
            color: var(--text-color);
            background: var(--light-bg);
            border-left-color: var(--primary-color);
        }
        
        section {
            display: none;
        }
        
        section.active {
            display: block;
        }
        
        .card {
            background: var(--element-bg);
            border: 1px solid var(--border-color);
            color: var(--text-color);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
        
        .modal-content {
            background: var(--element-bg);
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        h2 {
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-color);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: var(--text-color);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: var(--text-color);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(255, 215, 0, 0.3);
        }

        .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: var(--light-bg);
        }
        
        .table thead {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-hover));
        }
        
        .table thead th {
            color: var(--text-color);
            font-weight: 700;
            border: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav id="sidebar">
            <div class="sidebar-header text-center">
                <a class="navbar-brand" href="#">
                    <img src="logo.png" alt="CoderHub Logo">
                </a>
            </div>

            <ul class="list-unstyled components">
                <li class="active">
                    <a href="#dashboard-section"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                </li>
                <li>
                    <a href="#job-experiences-section"><i class="fas fa-briefcase me-2"></i>Job Experiences</a>
                </li>
                <li>
                    <a href="#portfolio-section"><i class="fas fa-folder-open me-2"></i>Portfolio</a>
                </li>
                <li>
                    <a href="#clients-section"><i class="fas fa-users me-2"></i>Clients</a>
                </li>
                <li>
                    <a href="#messages-section"><i class="fas fa-envelope me-2"></i>Messages</a>
                </li>
                <li>
                    <a href="#commissions-section"><i class="fas fa-file-signature me-2"></i>Commissions</a>
                </li>
                <li>
                    <a href="#projects-section"><i class="fas fa-briefcase me-2"></i>Projects</a>
                </li>
                <li>
                    <a href="change-password.php"><i class="fas fa-key me-2"></i>Change Password</a>
                </li>
                <li>
                    <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                </li>
            </ul>
        </nav>

        <div id="content">
            <button type="button" id="sidebarCollapse" class="btn btn-primary mb-4">
                <i class="fas fa-align-left"></i>
            </button>

            <section id="dashboard-section" class="active">
                <h2>Dashboard</h2>
                <div class="row">
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Job Experiences</h5>
                                <p class="card-text" id="job-count">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Portfolio Items</h5>
                                <p class="card-text" id="portfolio-count">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Clients</h5>
                                <p class="card-text" id="client-count">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Messages (<span id="unread-message-count">0</span> Unread)</h5>
                                <p class="card-text" id="message-count">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Commissions (<span id="unread-commission-count">0</span> Unread)</h5>
                                <p class="card-text" id="commission-count">0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <section id="job-experiences-section">
                <h2>Job Experiences</h2>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#job-experience-modal">Add New</button>
                <div class="table-responsive">
                    <table id="job-experiences-table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Company</th>
                                <th>Position</th>
                                <th>Duration</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="portfolio-section">
                <h2>Portfolio</h2>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#portfolio-modal">Add New</button>
                <div class="table-responsive">
                    <table id="portfolio-table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </section>
            
            <section id="clients-section">
                <h2>Clients</h2>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#client-modal">Add New</button>
                <div class="table-responsive">
                    <table id="clients-table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="messages-section">
                <h2>Messages</h2>
                <div class="table-responsive">
                    <table id="messages-table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="commissions-section">
                <h2>Commissions</h2>
                <div class="table-responsive">
                    <table id="commissions-table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Project Title</th>
                                <th>Description</th>
                                <th>Price Offer</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="projects-section">
                <h2>Projects (Approved Commissions)</h2>
                <div class="table-responsive">
                    <table id="projects-table" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Timestamp</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Project Title</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
    
    <!-- Job Experience Modal -->
    <div class="modal fade" id="job-experience-modal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" style="color: var(--primary-color);">Add/Edit Job Experience</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="job-experience-form">
                <input type="hidden" id="job-id">
                <div class="mb-3">
                    <label class="form-label">Company</label>
                    <input type="text" class="form-control" id="job-company" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="text" class="form-control" id="job-position" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Duration</label>
                    <input type="text" class="form-control" id="job-duration" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" id="job-description" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Portfolio Modal -->
    <div class="modal fade" id="portfolio-modal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" style="color: var(--primary-color);">Add/Edit Portfolio Item</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="portfolio-form" enctype="multipart/form-data">
                <input type="hidden" id="portfolio-id" name="id">
                <input type="hidden" id="portfolio-method" name="_method" value="POST">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" class="form-control" id="portfolio-title" name="title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" id="portfolio-description" name="description" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" class="form-control" id="portfolio-image" name="image">
                </div>
                <div class="mb-3">
                    <label class="form-label">URL (Optional)</label>
                    <input type="text" class="form-control" id="portfolio-url" name="url">
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
          </div>
        </div>
      </div>
    </div>
    
    
    <!-- Reply Modal -->
    <div class="modal fade" id="reply-modal" tabindex="-1" aria-labelledby="reply-modal-label" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="reply-modal-label">Send Email Reply</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="reply-form">
                <div class="mb-3">
                    <label for="reply-to-email" class="form-label">To (Email)</label>
                    <input type="email" class="form-control" id="reply-to-email" readonly required>
                </div>
                <div class="mb-3">
                    <label for="reply-subject" class="form-label">Subject</label>
                    <input type="text" class="form-control" id="reply-subject" required>
                </div>
                <div class="mb-3">
                    <label for="reply-body" class="form-label">Message</label>
                    <textarea class="form-control" id="reply-body" rows="8" required></textarea>
                </div>
                                <button type="submit" id="reply-send-btn" class="btn btn-primary">Send Reply</button>
            </form>
          </div>
        </div>
      </div>
    </div>

        <!-- Details Modal (used for messages, commissions, projects) -->
        <div class="modal fade" id="details-modal" tabindex="-1" aria-labelledby="details-modal-label" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="details-modal-label">Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="details-body">
                            <!-- Dynamically filled -->
                        </div>
                        <div id="details-actions" class="mt-3">
                            <!-- For projects: status selector + save button -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" id="details-reply-btn" class="btn btn-primary" style="display:none;">Reply</button>
                    </div>
                </div>
            </div>
        </div>

    <script src="js/jquery-3.7.0.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap5.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 for nicer alerts -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            const API_URL = 'api.php';

            $('#sidebarCollapse').on('click', function () {
                $('#sidebar, #content').toggleClass('active');
            });
            
            $('#sidebar ul li a').on('click', function(e) {
                e.preventDefault();
                const target = $(this).attr('href');
                $('section').removeClass('active');
                $(target).addClass('active');
                $('#sidebar ul li').removeClass('active');
                $(this).parent().addClass('active');
            });

            // Initialize DataTables
            const jobTable = $('#job-experiences-table').DataTable({
                responsive: true,
                ajax: {
                    url: `${API_URL}/job_experiences`,
                    dataSrc: ''
                },
                columns: [
                    { data: 'company' },
                    { data: 'position' },
                    { data: 'duration' },
                    { 
                        data: 'id',
                        render: function(data) {
                            return `<button class="btn btn-sm btn-warning me-2" onclick="editJob(${data})">Edit</button><button class="btn btn-sm btn-danger" onclick="deleteJob(${data})">Delete</button>`;
                        }
                    }
                ]
            });

            const portfolioTable = $('#portfolio-table').DataTable({
                responsive: true,
                ajax: {
                    url: `${API_URL}/portfolio`,
                    dataSrc: ''
                },
                columns: [
                    { data: 'title' },
                    { data: 'description' },
                    { 
                        data: 'image',
                        render: function(data) {
                            if (!data || data === 'null') return '';
                            return `<img src="${data}" width="100" alt="Portfolio image">`;
                        }
                    },
                    { 
                        data: 'id',
                        render: function(data) {
                            return `<button class="btn btn-sm btn-warning me-2" onclick="editPortfolio(${data})">Edit</button><button class="btn btn-sm btn-danger" onclick="deletePortfolio(${data})">Delete</button>`;
                        }
                    }
                ]
            });
            
            const clientsTable = $('#clients-table').DataTable({
                responsive: true,
                ajax: {
                    url: `${API_URL}/clients`,
                    dataSrc: ''
                },
                columns: [
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'phone' },
                    { 
                        data: 'id',
                        render: function(data) {
                            return `<button class="btn btn-sm btn-warning me-2" onclick="editClient(${data})">Edit</button><button class="btn btn-sm btn-danger" onclick="deleteClient(${data})">Delete</button>`;
                        }
                    }
                ]
            });

            const messagesTable = $('#messages-table').DataTable({
                responsive: true,
                ajax: {
                    url: `${API_URL}/messages`,
                    dataSrc: ''
                },
                columns: [
                    { data: 'timestamp', render: function(data) { return new Date(data).toLocaleString(); } },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'message', render: function(data) { return (data || '').substring(0, 100) + (data && data.length > 100 ? '...' : ''); } },
                    {
                        data: 'is_read',
                        render: function(data) {
                            return data == 1 ? '<span class="badge bg-success">Read</span>' : '<span class="badge bg-danger">Unread</span>';
                        }
                    },
                    { 
                        data: null, // Use null for data source to render custom content
                        render: function(row) {
                            const readStatusBtn = row.is_read == 1 
                                ? `<button class="btn btn-sm btn-info me-2" onclick="markMessageAsRead(${row.id}, 0)">Mark Unread</button>`
                                : `<button class="btn btn-sm btn-success me-2" onclick="markMessageAsRead(${row.id}, 1)">Mark Read</button>`;
                            return `${readStatusBtn}<button class="btn btn-sm btn-primary me-2" onclick="openReplyModal('${row.email}', 'Re: Your message on CoderHub')">Reply</button><button class="btn btn-sm btn-danger" onclick="deleteMessage(${row.id})">Delete</button>`;
                        }
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    if (data.is_read == 0) {
                        $(row).addClass('fw-bold'); // Highlight unread rows
                    }
                    $(row).css('cursor', 'pointer').addClass('clickable-row').data('row-type', 'message').data('row-data', JSON.stringify(data));
                }
            });

            const commissionsTable = $('#commissions-table').DataTable({
                responsive: true,
                ajax: {
                    url: `${API_URL}/commissions`,
                    dataSrc: ''
                },
                order: [[ 0, "desc" ]],
                columns: [
                    { data: 'timestamp', render: function(data) { return new Date(data).toLocaleString(); } },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'project_title' },
                    { data: 'project_description', render: function(data) { return (data || '').substring(0, 100) + (data && data.length > 100 ? '...' : ''); } },
                    { data: 'price', render: function(data) { return data ? `$${parseFloat(data).toFixed(2)}` : '$0.00'; } },
                    {
                        data: 'is_read',
                        render: function(data) {
                            return data == 1 ? '<span class="badge bg-success">Read</span>' : '<span class="badge bg-danger">Unread</span>';
                        }
                    },
                    { 
                        data: null, // Use null for data source to render custom content
                        render: function(row) {
                            const readStatusBtn = row.is_read == 1 
                                ? `<button class="btn btn-sm btn-info me-2" onclick="markCommissionAsRead(${row.id}, 0)">Mark Unread</button>`
                                : `<button class="btn btn-sm btn-success me-2" onclick="markCommissionAsRead(${row.id}, 1)">Mark Read</button>`;
                            const approveBtn = row.is_approved == 1
                                ? `<span class="badge bg-success me-2">Approved</span>`
                                : `<button class="btn btn-sm btn-success me-2" onclick="approveCommission(${row.id})">Approve</button>`;
                            return `${readStatusBtn}${approveBtn}<button class="btn btn-sm btn-primary me-2" onclick="openReplyModal('${row.email}', 'Re: Your commission request on CoderHub')">Reply</button><button class="btn btn-sm btn-danger" onclick="deleteCommission(${row.id})">Delete</button>`;
                        }
                    }
                ],
                createdRow: function(row, data, dataIndex) {
                    if (data.is_read == 0) {
                        $(row).addClass('fw-bold'); // Highlight unread rows
                    }
                    $(row).css('cursor', 'pointer').addClass('clickable-row').data('row-type', 'commission').data('row-data', JSON.stringify(data));
                }
            });

            // Projects table (approved commissions)
            const projectsTable = $('#projects-table').DataTable({
                responsive: true,
                ajax: {
                    url: `${API_URL}/projects`,
                    dataSrc: ''
                },
                order: [[ 0, "desc" ]],
                columns: [
                    { data: 'timestamp', render: function(data) { return new Date(data).toLocaleString(); } },
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'project_title' },
                    { data: 'project_description', render: function(data) { return (data || '').substring(0, 100) + (data && data.length > 100 ? '...' : ''); } },
                    { data: 'price', render: function(data) { return data ? `$${parseFloat(data).toFixed(2)}` : '$0.00'; } },
                    { data: null, render: function(row) {
                        return `<button class="btn btn-sm btn-primary me-2" onclick="openReplyModal('${row.email}', 'Re: Your project on CoderHub')">Contact</button><button class="btn btn-sm btn-danger" onclick="deleteProject(${row.id})">Remove</button>`;
                    } }
                ],
                createdRow: function(row, data, dataIndex) {
                    $(row).css('cursor', 'pointer').addClass('clickable-row').data('row-type', 'project').data('row-data', JSON.stringify(data));
                }
            });
            
            // Update dashboard counts
            function updateDashboardCounts() {
                jobTable.ajax.reload(function() { $('#job-count').text(jobTable.rows().count()); }, false);
                portfolioTable.ajax.reload(function() { $('#portfolio-count').text(portfolioTable.rows().count()); }, false);
                clientsTable.ajax.reload(function() { $('#client-count').text(clientsTable.rows().count()); }, false);
                messagesTable.ajax.reload(function() { 
                    $('#message-count').text(messagesTable.rows().count()); 
                    $('#unread-message-count').text(messagesTable.rows(function(idx, data, node) {
                        return data.is_read == 0;
                    }).count());
                }, false);
                commissionsTable.ajax.reload(function() { 
                    $('#commission-count').text(commissionsTable.rows().count()); 
                    $('#unread-commission-count').text(commissionsTable.rows(function(idx, data, node) {
                        return data.is_read == 0;
                    }).count());
                }, false);
                // Update projects count if projects table exists
                if (typeof projectsTable !== 'undefined') {
                    projectsTable.ajax.reload(function() {
                        // If you want to display a projects count somewhere, add DOM element and update here
                    }, false);
                }
            }

            // Initial dashboard count update and reload tables
            updateDashboardCounts();


            // Handle Job Experience Form
            $('#job-experience-form').on('submit', function(e) {
                e.preventDefault();
                const id = $('#job-id').val();
                const url = id ? `${API_URL}/job_experiences/${id}` : `${API_URL}/job_experiences`;
                const method = id ? 'PUT' : 'POST';
                $.ajax({
                    url: url,
                    method: method,
                    data: JSON.stringify({
                        company: $('#job-company').val(),
                        position: $('#job-position').val(),
                        duration: $('#job-duration').val(),
                        description: $('#job-description').val(),
                    }),
                    contentType: 'application/json',
                    success: function() {
                        $('#job-experience-modal').modal('hide');
                        jobTable.ajax.reload();
                        updateDashboardCounts();
                    }
                });
            });

            // Handle Portfolio Form
            $('#portfolio-form').on('submit', function(e) {
                e.preventDefault();
                const id = $('#portfolio-id').val();
                const url = id ? `${API_URL}/portfolio/${id}` : `${API_URL}/portfolio`;
                const method = 'POST'; // Always POST for form-data, handled by _method in PHP
                const formData = new FormData(this);
                if (id) {
                    $('#portfolio-method').val('PUT');
                } else {
                    $('#portfolio-method').val('POST');
                }

                $.ajax({
                    url: url,
                    method: method,
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function() {
                        $('#portfolio-modal').modal('hide');
                        portfolioTable.ajax.reload();
                        updateDashboardCounts();
                    }
                });
            });

            // Handle Client Form
            $('#client-form').on('submit', function(e) {
                e.preventDefault();
                const id = $('#client-id').val();
                const url = id ? `${API_URL}/clients/${id}` : `${API_URL}/clients`;
                const method = id ? 'PUT' : 'POST';
                $.ajax({
                    url: url,
                    method: method,
                    data: JSON.stringify({
                        name: $('#client-name').val(),
                        email: $('#client-email').val(),
                        phone: $('#client-phone').val(),
                        notes: $('#client-notes').val(),
                    }),
                    contentType: 'application/json',
                    success: function() {
                        $('#client-modal').modal('hide');
                        clientsTable.ajax.reload();
                        updateDashboardCounts();
                    }
                });
            });

            // Handle Reply Form Submission (submit event)
            $('#reply-form').on('submit', function(e) {
                e.preventDefault();
            });

            // Also bind click on the send button explicitly in case submit isn't intercepted
            $('#reply-send-btn').on('click', function(e) {
                e.preventDefault();
                const recipientEmail = $('#reply-to-email').val();
                const subject = $('#reply-subject').val();
                const body = $('#reply-body').val();

                $.ajax({
                    url: `${API_URL}/send_reply`,
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        recipient_email: recipientEmail,
                        subject: subject,
                        body: body
                    }),
                    success: function(response) {
                        // Use SweetAlert2 for a friendly success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Message sent',
                            text: response.message || 'Reply sent successfully!',
                            timer: 3000,
                            timerProgressBar: true,
                            showConfirmButton: false
                        });
                        $('#reply-modal').modal('hide');
                        $('#reply-form')[0].reset();
                        // refresh messages table
                        $('#messages-table').DataTable().ajax.reload(null, false);
                        updateDashboardCounts();
                    },
                    error: function(xhr) {
                        const err = xhr && xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Unknown error';
                        Swal.fire({
                            icon: 'error',
                            title: 'Failed to send',
                            text: err
                        });
                    }
                });
            });
        });

        function editJob(id) {
            $.get(`api.php/job_experiences`, function(data) {
                const job = data.find(j => j.id == id);
                if (job) {
                    $('#job-id').val(job.id);
                    $('#job-company').val(job.company);
                    $('#job-position').val(job.position);
                    $('#job-duration').val(job.duration);
                    $('#job-description').val(job.description);
                    $('#job-experience-modal').modal('show');
                }
            });
        }

        function deleteJob(id) {
            if (confirm('Are you sure you want to delete this job experience?')) {
                $.ajax({
                    url: `api.php/job_experiences/${id}`,
                    method: 'DELETE',
                    success: function() {
                        $('#job-experiences-table').DataTable().ajax.reload();
                        updateDashboardCounts();
                    }
                });
            }
        }
        
        function editPortfolio(id) {
            $.get(`api.php/portfolio`, function(data) {
                const item = data.find(i => i.id == id);
                if (item) {
                    $('#portfolio-id').val(item.id);
                    $('#portfolio-title').val(item.title);
                    $('#portfolio-description').val(item.description);
                    $('#portfolio-url').val(item.url);
                    $('#portfolio-method').val('PUT');
                    $('#portfolio-modal').modal('show');
                }
            });
        }

        function deletePortfolio(id) {
            if (confirm('Are you sure you want to delete this portfolio item?')) {
                $.ajax({
                    url: `api.php/portfolio/${id}`,
                    method: 'DELETE',
                    success: function() {
                        $('#portfolio-table').DataTable().ajax.reload();
                        updateDashboardCounts();
                    }
                });
            }
        }
        
        function editClient(id) {
            $.get(`api.php/clients`, function(data) {
                const client = data.find(c => c.id == id);
                if (client) {
                    $('#client-id').val(client.id);
                    $('#client-name').val(client.name);
                    $('#client-email').val(client.email);
                    $('#client-phone').val(client.phone);
                    $('#client-notes').val(client.notes);
                    $('#client-modal').modal('show');
                }
            });
        }
        
        function deleteClient(id) {
            if (confirm('Are you sure you want to delete this client?')) {
                $.ajax({
                    url: `api.php/clients/${id}`,
                    method: 'DELETE',
                    success: function() {
                        $('#clients-table').DataTable().ajax.reload();
                        updateDashboardCounts();
                    }
                });
            }
        }

        function markMessageAsRead(id, status) {
            $.ajax({
                url: `api.php/messages/${id}`,
                method: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify({ is_read: status }),
                success: function() {
                    $('#messages-table').DataTable().ajax.reload(null, false); // Reload without resetting pagination
                    updateDashboardCounts();
                }
            });
        }

        function deleteMessage(id) {
            if (confirm('Are you sure you want to delete this message?')) {
                $.ajax({
                    url: `api.php/messages/${id}`,
                    method: 'DELETE',
                    success: function() {
                        $('#messages-table').DataTable().ajax.reload();
                        updateDashboardCounts();
                    }
                });
            }
        }

        function markCommissionAsRead(id, status) {
            $.ajax({
                url: `api.php/commissions/${id}`,
                method: 'PUT',
                contentType: 'application/json',
                data: JSON.stringify({ is_read: status }),
                success: function() {
                    $('#commissions-table').DataTable().ajax.reload(null, false); // Reload without resetting pagination
                    updateDashboardCounts();
                }
            });
        }

        function deleteCommission(id) {
            if (confirm('Are you sure you want to delete this commission?')) {
                $.ajax({
                    url: `api.php/commissions/${id}`,
                    method: 'DELETE',
                    success: function() {
                        $('#commissions-table').DataTable().ajax.reload();
                        updateDashboardCounts();
                    }
                });
            }
        }

        function approveCommission(id) {
            Swal.fire({
                title: 'Approve commission? ',
                text: 'Approving will notify the client and mark this commission as approved.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Approve',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `api.php/commissions/approve`,
                        method: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({ id: id }),
                        success: function(resp) {
                            Swal.fire({ icon: 'success', title: 'Approved', text: resp.message || 'Commission approved and client notified.' });
                            $('#commissions-table').DataTable().ajax.reload(null, false);
                            if (typeof projectsTable !== 'undefined') projectsTable.ajax.reload();
                            updateDashboardCounts();
                        },
                        error: function(xhr) {
                            const err = xhr && xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Unknown error';
                            Swal.fire({ icon: 'error', title: 'Failed', text: err });
                        }
                    });
                }
            });
        }

        function deleteProject(id) {
            if (confirm('Remove this project (will delete the underlying commission)?')) {
                $.ajax({
                    url: `api.php/commissions/${id}`,
                    method: 'DELETE',
                    success: function() {
                        if (typeof projectsTable !== 'undefined') projectsTable.ajax.reload();
                        $('#commissions-table').DataTable().ajax.reload();
                        updateDashboardCounts();
                    }
                });
            }
        }

        function openReplyModal(recipientEmail, subjectPrefix) {
            $('#reply-to-email').val(recipientEmail);
            $('#reply-subject').val(subjectPrefix);
            $('#reply-body').val(''); // Clear previous message body
            $('#reply-modal').modal('show');
        }

        // --- Details modal helpers & row click handlers ---
        function openDetailsModal(type, data) {
            $('#details-reply-btn').hide().off('click');
            $('#details-actions').empty();
            let title = '';
            let html = '';

            if (type === 'message') {
                title = 'Message Details';
                html += `<p><strong>From:</strong> ${data.name} &lt;${data.email}&gt;</p>`;
                html += `<p><strong>When:</strong> ${new Date(data.timestamp).toLocaleString()}</p>`;
                html += `<hr><div>${$('<div/>').text(data.message).html().replace(/\n/g,'<br>')}</div>`;
                $('#details-reply-btn').show().on('click', function(){ openReplyModal(data.email, 'Re: Your message on CoderHub'); $('#details-modal').modal('hide'); });
            } else if (type === 'commission') {
                title = 'Commission Details';
                html += `<p><strong>Name:</strong> ${data.name} &lt;${data.email}&gt;</p>`;
                html += `<p><strong>When:</strong> ${new Date(data.timestamp).toLocaleString()}</p>`;
                html += `<p><strong>Project:</strong> ${data.project_title}</p>`;
                html += `<hr><div>${$('<div/>').text(data.project_description).html().replace(/\n/g,'<br>')}</div>`;
                html += `<p class="mt-2"><strong>Offered Price:</strong> ${data.price ? '$' + parseFloat(data.price).toFixed(2) : '$0.00'}</p>`;
                // reply button
                $('#details-reply-btn').show().on('click', function(){ openReplyModal(data.email, 'Re: Your commission request on CoderHub'); $('#details-modal').modal('hide'); });
            } else if (type === 'project') {
                title = 'Project Details';
                html += `<p><strong>Name:</strong> ${data.name} &lt;${data.email}&gt;</p>`;
                html += `<p><strong>When:</strong> ${new Date(data.timestamp).toLocaleString()}</p>`;
                html += `<p><strong>Project:</strong> ${data.project_title}</p>`;
                html += `<hr><div>${$('<div/>').text(data.project_description).html().replace(/\n/g,'<br>')}</div>`;
                html += `<p class="mt-2"><strong>Price:</strong> ${data.price ? '$' + parseFloat(data.price).toFixed(2) : '$0.00'}</p>`;

                // status selector + save button
                const statuses = ['pending','in progress','on hold','completed'];
                let select = `<div class="mb-2"><label class="form-label"><strong>Project Status</strong></label><select id="project-status-select" class="form-select">`;
                statuses.forEach(s => {
                    const sel = (s === (data.project_status || 'pending')) ? 'selected' : '';
                    select += `<option value="${s}" ${sel}>${s.charAt(0).toUpperCase()+s.slice(1)}</option>`;
                });
                select += '</select></div>';
                select += `<div class="mb-2"><label class="form-label">Note (optional)</label><textarea id="project-status-note" class="form-control" rows="3"></textarea></div>`;
                select += `<button id="save-project-status-btn" class="btn btn-primary mt-2">Save Status & Notify</button>`;
                $('#details-actions').html(select);

                // wire save button
                $('#save-project-status-btn').off('click').on('click', function() {
                    const newStatus = $('#project-status-select').val();
                    const note = $('#project-status-note').val();
                    Swal.fire({
                        title: 'Update project status?',
                        text: `This will set status to "${newStatus}" and send an email to the client.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Update',
                        cancelButtonText: 'Cancel'
                    }).then(choice => {
                        if (!choice.isConfirmed) return;
                        $.ajax({
                            url: `${API_URL}/projects/update_status`,
                            method: 'POST',
                            contentType: 'application/json',
                            data: JSON.stringify({ id: data.id, status: newStatus, note: note }),
                            success: function(resp) {
                                Swal.fire({ icon: 'success', title: 'Updated', text: resp.message || 'Status updated and client notified.' });
                                $('#details-modal').modal('hide');
                                if (typeof projectsTable !== 'undefined') projectsTable.ajax.reload(null, false);
                                if (typeof commissionsTable !== 'undefined') commissionsTable.ajax.reload(null, false);
                                updateDashboardCounts();
                            },
                            error: function(xhr) {
                                const err = xhr && xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : 'Unknown error';
                                Swal.fire({ icon: 'error', title: 'Failed', text: err });
                            }
                        });
                    });
                });
            }

            $('#details-modal-label').text(title);
            $('#details-body').html(html);
            $('#details-modal').modal('show');
        } // End of openDetailsModal function

        // Bind row click handlers (ignore clicks on buttons in the row)
        $(document).on('click', '#messages-table tbody tr.clickable-row', function(e) {
            if ($(e.target).closest('button, a').length) return;
            const data = JSON.parse($(this).data('row-data'));
            if (data) openDetailsModal('message', data);
        });
        $(document).on('click', '#commissions-table tbody tr.clickable-row', function(e) {
            if ($(e.target).closest('button, a').length) return;
            const data = JSON.parse($(this).data('row-data'));
            if (data) openDetailsModal('commission', data);
        });
        $(document).on('click', '#projects-table tbody tr.clickable-row', function(e) {
            if ($(e.target).closest('button, a').length) return;
            const data = JSON.parse($(this).data('row-data'));
            if (data) openDetailsModal('project', data);
        });

        // Make the details modal Reply button - reuse reply modal
        $(document).on('click', '#details-reply-btn', function(){
            // This is set up per item in openDetailsModal; kept as fallback
            $('#details-modal').modal('hide');
        });
        }); // End of $(document).ready()
    </script>
</body>
</html>