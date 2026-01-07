<?php require_once 'protect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Events - Admin Portal</title>
    <style>
        :root {
            --color-white: rgba(255, 255, 255, 1);
            --color-black: rgba(0, 0, 0, 1);
            --color-cream-50: rgba(252, 252, 249, 1);
            --color-cream-100: rgba(255, 255, 253, 1);
            --color-gray-200: rgba(245, 245, 245, 1);
            --color-gray-300: rgba(167, 169, 169, 1);
            --color-gray-400: rgba(119, 124, 124, 1);
            --color-slate-500: rgba(98, 108, 113, 1);
            --color-brown-600: rgba(94, 82, 64, 1);
            --color-charcoal-700: rgba(31, 33, 33, 1);
            --color-charcoal-800: rgba(38, 40, 40, 1);
            --color-slate-900: rgba(19, 52, 59, 1);
            --color-teal-300: rgba(50, 184, 198, 1);
            --color-teal-400: rgba(45, 166, 178, 1);
            --color-teal-500: rgba(33, 128, 141, 1);
            --color-teal-600: rgba(29, 116, 128, 1);
            --color-teal-700: rgba(26, 104, 115, 1);
            --color-red-400: rgba(255, 84, 89, 1);
            --color-red-500: rgba(192, 21, 47, 1);
            --color-orange-400: rgba(230, 129, 97, 1);
            --color-orange-500: rgba(168, 75, 47, 1);

            --color-background: var(--color-cream-50);
            --color-surface: var(--color-cream-100);
            --color-text: var(--color-slate-900);
            --color-text-secondary: var(--color-slate-500);
            --color-primary: var(--color-teal-500);
            --color-primary-hover: var(--color-teal-600);
            --color-primary-active: var(--color-teal-700);
            --color-border: rgba(94, 82, 64, 0.2);
            --color-error: var(--color-red-500);
            --color-success: var(--color-teal-500);
            --color-warning: var(--color-orange-500);

            --font-family-base: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-size-base: 14px;
            --font-size-sm: 12px;
            --font-size-lg: 16px;
            --font-size-xl: 18px;
            --font-weight-normal: 400;
            --font-weight-medium: 500;
            --font-weight-semibold: 550;

            --space-4: 4px;
            --space-8: 8px;
            --space-12: 12px;
            --space-16: 16px;
            --space-20: 20px;
            --space-24: 24px;
            --radius-base: 8px;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family-base);
            background-color: var(--color-background);
            color: var(--color-text);
            font-size: var(--font-size-base);
        }

        .admin-container {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: var(--color-slate-900);
            color: var(--color-cream-50);
            padding: var(--space-20);
            overflow-y: auto;
            box-shadow: var(--shadow-md);
        }

        .sidebar h2 {
            font-size: var(--font-size-lg);
            margin-bottom: var(--space-20);
            text-align: center;
            border-bottom: 2px solid var(--color-teal-500);
            padding-bottom: var(--space-12);
        }

        .nav-menu {
            list-style: none;
        }

        .nav-item {
            margin-bottom: var(--space-12);
        }

        .nav-link {
            display: block;
            padding: var(--space-12) var(--space-16);
            color: var(--color-cream-50);
            text-decoration: none;
            border-radius: var(--radius-base);
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: var(--font-weight-medium);
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--color-teal-500);
            transform: translateX(5px);
        }

        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: var(--space-24);
        }

        .panel {
            display: none;
        }

        .panel.active {
            display: block;
        }

        .panel-header {
            margin-bottom: var(--space-24);
            padding-bottom: var(--space-16);
            border-bottom: 2px solid var(--color-border);
        }

        .panel-header h1 {
            font-size: var(--font-size-xl);
            color: var(--color-slate-900);
        }

        .form-group {
            margin-bottom: var(--space-16);
        }

        .form-label {
            display: block;
            margin-bottom: var(--space-8);
            font-weight: var(--font-weight-medium);
            color: var(--color-text);
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: var(--space-12);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-base);
            font-family: var(--font-family-base);
            font-size: var(--font-size-base);
            color: var(--color-text);
            background-color: var(--color-surface);
            transition: border-color 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(33, 128, 141, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn {
            padding: var(--space-12) var(--space-20);
            border: none;
            border-radius: var(--radius-base);
            font-size: var(--font-size-base);
            font-weight: var(--font-weight-medium);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--color-primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--color-primary-hover);
        }

        .btn-secondary {
            background-color: rgba(94, 82, 64, 0.15);
            color: var(--color-text);
            margin-left: var(--space-12);
        }

        .btn-secondary:hover {
            background-color: rgba(94, 82, 64, 0.25);
        }

        .btn-danger {
            background-color: var(--color-error);
            color: white;
        }

        .btn-danger:hover {
            background-color: #d11830;
        }

        .btn-success {
            background-color: var(--color-success);
            color: white;
        }

        .btn-warning {
            background-color: var(--color-warning);
            color: white;
        }

        .btn-sm {
            padding: var(--space-8) var(--space-12);
            font-size: var(--font-size-sm);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--color-surface);
            border-radius: var(--radius-base);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .table th {
            background-color: var(--color-slate-900);
            color: white;
            padding: var(--space-16);
            text-align: left;
            font-weight: var(--font-weight-semibold);
        }

        .table td {
            padding: var(--space-12) var(--space-16);
            border-bottom: 1px solid var(--color-border);
        }

        .table tbody tr:hover {
            background-color: rgba(33, 128, 141, 0.05);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: var(--color-surface);
            padding: var(--space-24);
            border-radius: var(--radius-base);
            box-shadow: var(--shadow-md);
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--space-20);
            padding-bottom: var(--space-16);
            border-bottom: 1px solid var(--color-border);
        }

        .modal-header h2 {
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: var(--font-size-xl);
            cursor: pointer;
            color: var(--color-text);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-16);
            margin-bottom: var(--space-24);
        }

        .stat-card {
            background-color: var(--color-surface);
            padding: var(--space-20);
            border-radius: var(--radius-base);
            box-shadow: var(--shadow-sm);
            border-left: 4px solid var(--color-primary);
        }

        .stat-card h3 {
            color: var(--color-text-secondary);
            font-size: var(--font-size-sm);
            margin-bottom: var(--space-8);
        }

        .stat-card .value {
            font-size: 28px;
            font-weight: var(--font-weight-semibold);
            color: var(--color-slate-900);
        }

        .alert {
            padding: var(--space-16);
            border-radius: var(--radius-base);
            margin-bottom: var(--space-16);
        }

        .alert-success {
            background-color: rgba(33, 128, 141, 0.15);
            color: var(--color-success);
            border: 1px solid var(--color-success);
        }

        .alert-error {
            background-color: rgba(192, 21, 47, 0.15);
            color: var(--color-error);
            border: 1px solid var(--color-error);
        }

        .alert-warning {
            background-color: rgba(168, 75, 47, 0.15);
            color: var(--color-warning);
            border: 1px solid var(--color-warning);
        }

        .actions-btn {
            display: flex;
            gap: var(--space-8);
        }

        .badge {
            display: inline-block;
            padding: var(--space-4) var(--space-8);
            border-radius: 12px;
            font-size: var(--font-size-sm);
            font-weight: var(--font-weight-medium);
        }

        .badge-primary {
            background-color: rgba(33, 128, 141, 0.2);
            color: var(--color-primary);
        }

        .badge-success {
            background-color: rgba(33, 128, 141, 0.2);
            color: var(--color-success);
        }

        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid var(--color-border);
            border-top-color: var(--color-primary);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .color-input {
            height: 40px;
            cursor: pointer;
        }

        .section-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-16);
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                display: flex;
                flex-wrap: wrap;
            }

            .nav-menu {
                display: flex;
                flex-wrap: wrap;
                width: 100%;
            }

            .nav-item {
                flex: 1;
                min-width: 150px;
                margin-bottom: 0;
            }

            .section-row {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <h2>Elite Events</h2>
            <div style="text-align:center; margin:20px 0; padding:12px; background:rgba(255,255,255,0.1); border-radius:8px;">
    <a href="logout.php" style="color:#fff; text-decoration:none; font-weight:500; padding:8px 16px; background:#c01530; border-radius:6px; font-size:14px; display:inline-block;">🚪 Logout</a>
</div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link active" onclick="showPanel('dashboard')">📊 Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="showPanel('clients')">👥 Client Records</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="showPanel('quotes')">📝 Quote Requests</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="showPanel('whatsapp')">💬 WhatsApp Messages</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="showPanel('customization')">⚙️ Customization</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="exportData()">📥 Export Data</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" onclick="clearAllData()">🗑️ Clear All</a>
                </li>
            </ul>
 

        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Dashboard Panel -->
            <div id="dashboard" class="panel active">
                <div class="panel-header">
                    <h1>Dashboard</h1>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Clients</h3>
                        <div class="value" id="totalClients">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Pending Events</h3>
                        <div class="value" id="pendingEvents">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Completed Events</h3>
                        <div class="value" id="completedEvents">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>WhatsApp Chats</h3>
                        <div class="value" id="totalChats">0</div>
                    </div>
                    <div class="stat-card">
                        <h3>Quote Requests</h3>
                        <div class="value" id="totalQuotes">0</div>
                    </div>
                </div>

                <div class="panel-header">
                    <h1>Recent Clients</h1>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Event Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="recentClientsTable">
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--color-text-secondary);">No clients yet</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Client Records Panel -->
            <div id="clients" class="panel">
                <div class="panel-header">
                    <h1>Client Records</h1>
                </div>

                <button class="btn btn-primary" onclick="openAddClientModal()">+ Add New Client</button>

                <div style="margin-top: var(--space-20);">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>WhatsApp</th>
                                <th>Event Type</th>
                                <th>Event Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="clientsTable">
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--color-text-secondary);">No clients added yet. Click the button above to add one.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quote Requests Panel -->
            <div id="quotes" class="panel">
                <div class="panel-header">
                    <h1>Quote Requests</h1>
                </div>

                <div style="margin-top: var(--space-20);">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Event Type</th>
                                <th>Event Date</th>
                                <th>Guests</th>
                                <th>Message</th>
                                <th>Received</th>
                            </tr>
                        </thead>
                        <tbody id="quotesTable">
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--color-text-secondary);">No quote requests yet.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- WhatsApp Messages Panel -->
            <div id="whatsapp" class="panel">
                <div class="panel-header">
                    <h1>WhatsApp Messages</h1>
                </div>

                <div style="margin-bottom: var(--space-20);">
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--space-16);">
                        Select a client and send them a WhatsApp message directly to their phone number.
                    </p>

                    <div class="form-group">
                        <label class="form-label">Select Client</label>
                        <select id="whatsappClientSelect" class="form-select" onchange="updateWhatsappPreview()">
                            <option value="">-- Choose a client --</option>
                        </select>
                    </div>

                    <div id="clientPreview" style="display: none; background-color: var(--color-surface); padding: var(--space-16); border-radius: var(--radius-base); margin-bottom: var(--space-16);">
                        <p><strong>Client:</strong> <span id="previewName"></span></p>
                        <p><strong>WhatsApp:</strong> <span id="previewWhatsapp"></span></p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Message</label>
                        <textarea id="whatsappMessage" class="form-textarea" placeholder="Type your message here..."></textarea>
                    </div>

                    <button class="btn btn-success" onclick="sendWhatsapp()">💬 Send WhatsApp Message</button>
                </div>

                <hr style="margin: var(--space-24) 0; border: none; border-top: 1px solid var(--color-border);">

                <div class="panel-header">
                    <h1>Message History</h1>
                </div>

                <div id="whatsappHistory" style="max-height: 400px; overflow-y: auto;">
                    <p style="color: var(--color-text-secondary); text-align: center;">No messages sent yet</p>
                </div>
            </div>

            <!-- Customization Panel -->
            <div id="customization" class="panel">
                <div class="panel-header">
                    <h1>Website Customization</h1>
                </div>

                <div class="section-row">
                    <div class="form-group">
                        <label class="form-label">Company Name</label>
                        <input type="text" id="companyName" class="form-input" placeholder="Elite Events">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Primary Color</label>
                        <input type="color" id="primaryColor" class="form-input color-input" value="#218D8D">
                    </div>
                </div>

                <div class="section-row">
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" id="phoneNumber" class="form-input" placeholder="+254 712 345 678">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" id="emailAddress" class="form-input" placeholder="info@eliteevents.com">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Business Address</label>
                    <input type="text" id="businessAddress" class="form-input" placeholder="123 Karen Road, Nairobi, Kenya">
                </div>

                <div class="form-group">
                    <label class="form-label">Business Hours</label>
                    <input type="text" id="businessHours" class="form-input" placeholder="Monday - Friday: 9am - 6pm">
                </div>

                <div class="form-group">
                    <label class="form-label">About Us (Short)</label>
                    <textarea id="aboutUs" class="form-textarea" placeholder="Tell your story..."></textarea>
                </div>

                <button class="btn btn-primary" onclick="saveCustomization()">💾 Save Customization</button>
            </div>
        </main>
    </div>

    <!-- Add/Edit Client Modal -->
    <div id="clientModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Client</h2>
                <button class="modal-close" onclick="closeClientModal()">&times;</button>
            </div>

            <div class="form-group">
                <label class="form-label">Full Name *</label>
                <input type="text" id="clientName" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" id="clientEmail" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="tel" id="clientPhone" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">WhatsApp Number *</label>
                <input type="tel" id="clientWhatsapp" class="form-input" placeholder="e.g., +254712345678">
            </div>

            <div class="form-group">
                <label class="form-label">Event Type *</label>
                <select id="clientEventType" class="form-select">
                    <option value="">-- Select --</option>
                    <option value="Wedding">Wedding</option>
                    <option value="Corporate">Corporate</option>
                    <option value="Birthday">Birthday Party</option>
                    <option value="Graduation">Graduation</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Event Date</label>
                <input type="date" id="clientEventDate" class="form-input">
            </div>

            <div class="form-group">
                <label class="form-label">Number of Guests</label>
                <input type="number" id="clientGuests" class="form-input" min="1">
            </div>

            <div class="form-group">
                <label class="form-label">Status</label>
                <select id="clientStatus" class="form-select">
                    <option value="Pending">Pending</option>
                    <option value="Confirmed">Confirmed</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Notes</label>
                <textarea id="clientNotes" class="form-textarea" placeholder="Add any notes about this client..."></textarea>
            </div>

            <div style="display: flex; gap: var(--space-12);">
                <button class="btn btn-primary" onclick="saveClient()">💾 Save Client</button>
                <button class="btn btn-secondary" onclick="closeClientModal()">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        // Initialize data storage
        const DATA_KEY = 'eliteEventsAdminData';
        const CUSTOMIZATION_KEY = 'eliteEventsCustomization';
        const MESSAGES_KEY = 'eliteEventsMessages';

        let currentEditingId = null;

        // Initialize app
        function init() {
            loadCustomization();
            loadClients();
            loadQuotesFromServer();
            updateDashboard();
            populateWhatsappSelect();
        }

        // Show/Hide Panels
        function showPanel(panelId) {
            document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
            document.getElementById(panelId).classList.add('active');

            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
            event.target.classList.add('active');

            if (panelId === 'clients') loadClients();
            if (panelId === 'dashboard') updateDashboard();
            if (panelId === 'quotes') loadQuotesFromServer();
            if (panelId === 'whatsapp') {
                populateWhatsappSelect();
                loadMessageHistory();
            }
        }

        // Client Management
        function openAddClientModal() {
            currentEditingId = null;
            document.getElementById('modalTitle').textContent = 'Add New Client';
            document.getElementById('clientName').value = '';
            document.getElementById('clientEmail').value = '';
            document.getElementById('clientPhone').value = '';
            document.getElementById('clientWhatsapp').value = '';
            document.getElementById('clientEventType').value = '';
            document.getElementById('clientEventDate').value = '';
            document.getElementById('clientGuests').value = '';
            document.getElementById('clientStatus').value = 'Pending';
            document.getElementById('clientNotes').value = '';
            document.getElementById('clientModal').classList.add('show');
        }

        function closeClientModal() {
            document.getElementById('clientModal').classList.remove('show');
        }

        function saveClient() {
            const name = document.getElementById('clientName').value.trim();
            const whatsapp = document.getElementById('clientWhatsapp').value.trim();
            const eventType = document.getElementById('clientEventType').value;

            if (!name || !whatsapp || !eventType) {
                alert('Please fill in required fields: Name, WhatsApp, and Event Type');
                return;
            }

            let clients = getClients();

            if (currentEditingId === null) {
                const newClient = {
                    id: Date.now(),
                    name: name,
                    email: document.getElementById('clientEmail').value,
                    phone: document.getElementById('clientPhone').value,
                    whatsapp: whatsapp,
                    eventType: eventType,
                    eventDate: document.getElementById('clientEventDate').value,
                    guests: document.getElementById('clientGuests').value,
                    status: document.getElementById('clientStatus').value,
                    notes: document.getElementById('clientNotes').value,
                    createdAt: new Date().toLocaleString()
                };
                clients.push(newClient);
            } else {
                const index = clients.findIndex(c => c.id === currentEditingId);
                if (index !== -1) {
                    clients[index] = {
                        ...clients[index],
                        name: name,
                        email: document.getElementById('clientEmail').value,
                        phone: document.getElementById('clientPhone').value,
                        whatsapp: whatsapp,
                        eventType: eventType,
                        eventDate: document.getElementById('clientEventDate').value,
                        guests: document.getElementById('clientGuests').value,
                        status: document.getElementById('clientStatus').value,
                        notes: document.getElementById('clientNotes').value
                    };
                }
            }

            localStorage.setItem(DATA_KEY, JSON.stringify(clients));
            closeClientModal();
            loadClients();
            updateDashboard();
            populateWhatsappSelect();
        }

        function editClient(id) {
            const clients = getClients();
            const client = clients.find(c => c.id === id);

            if (!client) return;

            currentEditingId = id;
            document.getElementById('modalTitle').textContent = 'Edit Client';
            document.getElementById('clientName').value = client.name;
            document.getElementById('clientEmail').value = client.email;
            document.getElementById('clientPhone').value = client.phone;
            document.getElementById('clientWhatsapp').value = client.whatsapp;
            document.getElementById('clientEventType').value = client.eventType;
            document.getElementById('clientEventDate').value = client.eventDate;
            document.getElementById('clientGuests').value = client.guests;
            document.getElementById('clientStatus').value = client.status;
            document.getElementById('clientNotes').value = client.notes;
            document.getElementById('clientModal').classList.add('show');
        }

        function deleteClient(id) {
            if (!confirm('Are you sure you want to delete this client?')) return;

            let clients = getClients();
            clients = clients.filter(c => c.id !== id);
            localStorage.setItem(DATA_KEY, JSON.stringify(clients));
            loadClients();
            updateDashboard();
            populateWhatsappSelect();
        }

        function getClients() {
            const data = localStorage.getItem(DATA_KEY);
            return data ? JSON.parse(data) : [];
        }

        function loadClients() {
            const clients = getClients();
            const tbody = document.getElementById('clientsTable');

            if (clients.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: var(--color-text-secondary);">No clients added yet. Click the button above to add one.</td></tr>';
                return;
            }

            tbody.innerHTML = clients.map(client => `
                <tr>
                    <td><strong>${client.name}</strong></td>
                    <td>${client.email || '-'}</td>
                    <td>${client.phone || '-'}</td>
                    <td>${client.whatsapp || '-'}</td>
                    <td><span class="badge badge-primary">${client.eventType}</span></td>
                    <td>${client.eventDate || '-'}</td>
                    <td>
                        <span class="badge" style="background-color: ${getStatusColor(client.status)}; color: white;">
                            ${client.status}
                        </span>
                    </td>
                    <td class="actions-btn">
                        <button class="btn btn-sm btn-primary" onclick="editClient(${client.id})">✏️ Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteClient(${client.id})">🗑️ Delete</button>
                    </td>
                </tr>
            `).join('');
        }

        function getStatusColor(status) {
            const colors = {
                'Pending': '#E6814D',
                'Confirmed': '#2180A0',
                'Completed': '#218D8D',
                'Cancelled': '#C01530'
            };
            return colors[status] || '#218D8D';
        }

        // WhatsApp Integration
        function populateWhatsappSelect() {
            const clients = getClients();
            const quotes = Array.isArray(window.__quotes) ? window.__quotes : [];
            const select = document.getElementById('whatsappClientSelect');
            select.innerHTML = '<option value="">-- Choose a client --</option>';

            // Saved clients (local)
            clients.forEach(client => {
                const contact = client.whatsapp || client.phone;
                if (contact) {
                    const option = document.createElement('option');
                    option.value = `client:${client.id}`;
                    option.textContent = `${client.name} (${contact})`;
                    select.appendChild(option);
                }
            });

            // Quote requests (server)
            quotes.forEach(q => {
                const contact = q.phone;
                if (contact) {
                    const option = document.createElement('option');
                    option.value = `quote:${q.id}`;
                    option.textContent = `${q.name} (${contact}) [Quote]`;
                    select.appendChild(option);
                }
            });
        }

        function updateWhatsappPreview() {
            const value = document.getElementById('whatsappClientSelect').value;
            const preview = document.getElementById('clientPreview');
            if (!value) { preview.style.display = 'none'; return; }

            const [type, idStr] = value.split(':');
            const id = parseInt(idStr, 10);
            let name = '';
            let contact = '';

            if (type === 'client') {
                const c = getClients().find(c => c.id == id);
                if (c) { name = c.name || ''; contact = c.whatsapp || c.phone || ''; }
            } else if (type === 'quote') {
                const q = (Array.isArray(window.__quotes) ? window.__quotes : []).find(x => Number(x.id) === id);
                if (q) { name = q.name || ''; contact = q.phone || ''; }
            }

            if (name && contact) {
                document.getElementById('previewName').textContent = name;
                document.getElementById('previewWhatsapp').textContent = contact;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }

        function sendWhatsapp() {
            const value = document.getElementById('whatsappClientSelect').value;
            const message = document.getElementById('whatsappMessage').value.trim();

            if (!value) { alert('Please select a client'); return; }
            if (!message) { alert('Please enter a message'); return; }

            const [type, idStr] = value.split(':');
            const id = parseInt(idStr, 10);

            let name = '';
            let contact = '';

            if (type === 'client') {
                const c = getClients().find(c => c.id == id);
                if (!c) return; name = c.name || ''; contact = c.whatsapp || c.phone || '';
            } else if (type === 'quote') {
                const q = (Array.isArray(window.__quotes) ? window.__quotes : []).find(x => Number(x.id) === id);
                if (!q) return; name = q.name || ''; contact = q.phone || '';
            }

            if (!contact) { alert('Selected contact has no valid phone/WhatsApp number.'); return; }

            const encodedMessage = encodeURIComponent(message);
            const whatsappNumber = String(contact).replace(/\D/g, '');
            const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;

            let messages = JSON.parse(localStorage.getItem(MESSAGES_KEY) || '[]');
            messages.unshift({ id: Date.now(), clientName: name, clientWhatsapp: contact, message: message, timestamp: new Date().toLocaleString() });
            localStorage.setItem(MESSAGES_KEY, JSON.stringify(messages));

            window.open(whatsappUrl, '_blank');
            document.getElementById('whatsappMessage').value = '';
            loadMessageHistory();
            alert('Opening WhatsApp. Your message is ready to send!');
        }

        function loadMessageHistory() {
            const messages = JSON.parse(localStorage.getItem(MESSAGES_KEY) || '[]');
            const historyDiv = document.getElementById('whatsappHistory');

            if (messages.length === 0) {
                historyDiv.innerHTML = '<p style="color: var(--color-text-secondary); text-align: center;">No messages sent yet</p>';
                return;
            }

            historyDiv.innerHTML = messages.map(msg => `
                <div style="background-color: var(--color-surface); padding: var(--space-16); border-radius: var(--radius-base); margin-bottom: var(--space-12); border-left: 4px solid var(--color-primary);">
                    <div style="display: flex; justify-content: space-between; margin-bottom: var(--space-8);">
                        <strong>${msg.clientName}</strong>
                        <small style="color: var(--color-text-secondary);">${msg.timestamp}</small>
                    </div>
                    <p style="color: var(--color-text-secondary); margin-bottom: var(--space-8);">${msg.clientWhatsapp}</p>
                    <p style="margin: 0; word-wrap: break-word;">${msg.message}</p>
                </div>
            `).join('');
        }

        // Customization
        function loadCustomization() {
            const customization = JSON.parse(localStorage.getItem(CUSTOMIZATION_KEY) || '{}');
            document.getElementById('companyName').value = customization.companyName || 'Elite Events';
            document.getElementById('primaryColor').value = customization.primaryColor || '#218D8D';
            document.getElementById('phoneNumber').value = customization.phoneNumber || '+254 712 345 678';
            document.getElementById('emailAddress').value = customization.emailAddress || 'info@eliteevents.com';
            document.getElementById('businessAddress').value = customization.businessAddress || '123 Karen Road, Nairobi, Kenya';
            document.getElementById('businessHours').value = customization.businessHours || 'Monday - Friday: 9am - 6pm';
            document.getElementById('aboutUs').value = customization.aboutUs || '';
        }

        function saveCustomization() {
            const customization = {
                companyName: document.getElementById('companyName').value,
                primaryColor: document.getElementById('primaryColor').value,
                phoneNumber: document.getElementById('phoneNumber').value,
                emailAddress: document.getElementById('emailAddress').value,
                businessAddress: document.getElementById('businessAddress').value,
                businessHours: document.getElementById('businessHours').value,
                aboutUs: document.getElementById('aboutUs').value
            };

            localStorage.setItem(CUSTOMIZATION_KEY, JSON.stringify(customization));
            alert('✅ Customization settings saved successfully!');
        }

        // Dashboard
        function updateDashboard() {
            const clients = getClients();
            const messages = JSON.parse(localStorage.getItem(MESSAGES_KEY) || '[]');

            document.getElementById('totalClients').textContent = clients.length;
            document.getElementById('pendingEvents').textContent = clients.filter(c => c.status === 'Pending').length;
            document.getElementById('completedEvents').textContent = clients.filter(c => c.status === 'Completed').length;
            document.getElementById('totalChats').textContent = messages.length;
            if (document.getElementById('totalQuotes')) {
                document.getElementById('totalQuotes').textContent = (window.__quotes || []).length;
            }

            // Recent clients
            const recent = clients.slice(-5).reverse();
            const tbody = document.getElementById('recentClientsTable');

            if (recent.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: var(--color-text-secondary);">No clients yet</td></tr>';
                return;
            }

            tbody.innerHTML = recent.map(client => `
                <tr>
                    <td><strong>${client.name}</strong></td>
                    <td>${client.email || '-'}</td>
                    <td>${client.phone || '-'}</td>
                    <td><span class="badge badge-primary">${client.eventType}</span></td>
                    <td><span class="badge" style="background-color: ${getStatusColor(client.status)}; color: white;">${client.status}</span></td>
                </tr>
            `).join('');
        }

        // Export Data
        function exportData() {
            const clients = getClients();
            const messages = JSON.parse(localStorage.getItem(MESSAGES_KEY) || '[]');
            const customization = JSON.parse(localStorage.getItem(CUSTOMIZATION_KEY) || '{}');

            const exportData = {
                exportedAt: new Date().toLocaleString(),
                clients: clients,
                messages: messages,
                customization: customization
            };

            const dataStr = JSON.stringify(exportData, null, 2);
            const dataBlob = new Blob([dataStr], { type: 'application/json' });
            const url = URL.createObjectURL(dataBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `EliteEvents_Backup_${new Date().toISOString().slice(0, 10)}.json`;
            link.click();
            URL.revokeObjectURL(url);
        }

        // Clear All Data
        function clearAllData() {
            if (!confirm('⚠️ WARNING: This will delete ALL data. Are you sure?')) return;
            if (!confirm('This action cannot be undone. Click OK again to confirm.')) return;

            localStorage.removeItem(DATA_KEY);
            localStorage.removeItem(MESSAGES_KEY);
            localStorage.removeItem(CUSTOMIZATION_KEY);

            init();
            alert('✅ All data has been cleared');
        }

        // Load quotes from server (DB)
        async function loadQuotesFromServer() {
            try {
                const res = await fetch('quotes_list.php', { cache: 'no-store' });
                if (!res.ok) throw new Error('Failed to load');
                const data = await res.json();
                window.__quotes = Array.isArray(data) ? data : [];
                renderQuotesTable(window.__quotes);
                updateDashboard();
            } catch (e) {
                window.__quotes = [];
                renderQuotesTable([]);
            }
        }

        function renderQuotesTable(items) {
            const tbody = document.getElementById('quotesTable');
            if (!tbody) return;
            if (!items || items.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align: center; color: var(--color-text-secondary);">No quote requests yet.</td></tr>';
                return;
            }
            tbody.innerHTML = items.map(q => `
                <tr>
                    <td><strong>${escapeHtml(q.name || '')}</strong></td>
                    <td>${escapeHtml(q.phone || '')}</td>
                    <td>${escapeHtml(q.email || '-')}</td>
                    <td>${escapeHtml(q.event_type || '-')}</td>
                    <td>${escapeHtml(q.event_date || '-')}</td>
                    <td>${q.guests != null ? q.guests : '-'}</td>
                    <td style="max-width:260px; overflow-wrap:anywhere;">${escapeHtml(q.message || '')}</td>
                    <td>${escapeHtml(q.created_at || '')}</td>
                </tr>
            `).join('');
        }

        function escapeHtml(str) {
            return String(str).replace(/[&<>\"]+/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','\"':'&quot;'}[s]));
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('clientModal');
            if (event.target === modal) {
                closeClientModal();
            }
        }

        // Initialize on load
        window.addEventListener('load', init);
    </script>
</body>
</html>
