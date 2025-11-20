<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flash Contacts - Contact Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            margin: 20px auto;
            max-width: 1200px;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.1);
            transform: translateY(-1px);
            transition: all 0.3s ease;
        }
        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .form-control {
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .modal-content {
            border-radius: 15px;
            border: none;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            border: none;
        }
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/contacts">
                <i class="bi bi-people-fill me-2"></i>Flash Contacts
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="/contacts">
                            <i class="bi bi-house-door me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="document.querySelector('[data-bs-target=\"#addContactModal\"]').click()">
                            <i class="bi bi-person-plus me-1"></i>Add Contact
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        <div id="flash-messages" hx-swap-oob="true"></div>
    </div>

    <?= $this->renderSection('content') ?>

    <script src="https://cdn.jsdelivr.net/npm/htmx.org@2.0.8/dist/htmx.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script>
        document.addEventListener('htmx:afterSwap', function() {
            // Reinitialize HTMX on the new content
            htmx.process(document.body);

            const contactList = document.getElementById('contact-list');
            const noContactsMessage = document.getElementById('no-contacts-message');

            if (contactList && noContactsMessage) {
                const hasContacts = contactList.children.length > 0;
                noContactsMessage.style.display = hasContacts ? 'none' : 'block';
            }
        });

        // Handle HTMX errors
        document.addEventListener('htmx:responseError', function(event) {
            console.error('HTMX Response Error:', event.detail);
            const errorMessage = document.createElement('div');
            errorMessage.className = 'alert alert-danger alert-dismissible fade show';
            errorMessage.innerHTML = `
                <strong>Error:</strong> Failed to process request. Please try again.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            errorMessage.setAttribute('hx-swap-oob', 'true');
            errorMessage.id = 'flash-messages';
            document.body.appendChild(errorMessage);

            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (errorMessage.parentNode) {
                    errorMessage.parentNode.removeChild(errorMessage);
                }
            }, 5000);
        });

        document.addEventListener('htmx:sendError', function(event) {
            console.error('HTMX Send Error:', event.detail);
            const errorMessage = document.createElement('div');
            errorMessage.className = 'alert alert-warning alert-dismissible fade show';
            errorMessage.innerHTML = `
                <strong>Network Error:</strong> Unable to connect to server. Please check your connection.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            errorMessage.setAttribute('hx-swap-oob', 'true');
            errorMessage.id = 'flash-messages';
            document.body.appendChild(errorMessage);

            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (errorMessage.parentNode) {
                    errorMessage.parentNode.removeChild(errorMessage);
                }
            }, 5000);
        });

        // Handle modal events for proper initialization
        document.addEventListener('shown.bs.modal', function (e) {
            // Process HTMX in modal content
            const modalBody = e.target.querySelector('.modal-body');
            if (modalBody) {
                htmx.process(modalBody);
            }
        });

        // Custom event to refresh contact list state
        document.addEventListener('refreshContacts', function() {
            // Force HTMX to reinitialize any event listeners
            htmx.process(document.body);
        });
    </script>
</body>
</html>
