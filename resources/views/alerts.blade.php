<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alerts Management | Water Hyacinth Monitoring</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2c7da0;
            --secondary: #a9d6e5;
            --danger: #e63946;
            --warning: #ffb74d;
            --success: #4caf50;
            --info: #2196f3;
            --dark: #343a40;
            --light: #f8f9fa;
            --gray: #6c757d;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(120deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            box-shadow: var(--box-shadow);
        }
        
        h1, h2, h3, h4 {
            margin-bottom: 15px;
            color: var(--dark);
        }
        
        .page-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .page-title i {
            font-size: 2rem;
        }
        
        .card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 20px;
            margin-bottom: 25px;
        }
        
        .grid-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }
        
        @media (max-width: 992px) {
            .grid-container {
                grid-template-columns: 1fr;
            }
        }
        
        .alert-item {
            display: flex;
            border-left: 5px solid;
            padding: 15px;
            margin-bottom: 15px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }
        
        .alert-item:hover {
            transform: translateY(-3px);
        }
        
        .alert-danger {
            border-left-color: var(--danger);
        }
        
        .alert-warning {
            border-left-color: var(--warning);
        }
        
        .alert-info {
            border-left-color: var(--info);
        }
        
        .alert-success {
            border-left-color: var(--success);
        }
        
        .alert-icon {
            font-size: 1.8rem;
            margin-right: 15px;
            display: flex;
            align-items: center;
        }
        
        .alert-danger .alert-icon {
            color: var(--danger);
        }
        
        .alert-warning .alert-icon {
            color: var(--warning);
        }
        
        .alert-info .alert-icon {
            color: var(--info);
        }
        
        .alert-success .alert-icon {
            color: var(--success);
        }
        
        .alert-content {
            flex: 1;
        }
        
        .alert-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .alert-desc {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .alert-time {
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 5px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
        }
        
        select.form-control {
            height: 45px;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #236685;
        }
        
        .btn-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #d32f2f;
        }
        
        .btn-success {
            background-color: var(--success);
            color: white;
        }
        
        .btn-success:hover {
            background-color: #388e3c;
        }
        
        .contacts-list {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            padding: 10px;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .contact-item:last-child {
            border-bottom: none;
        }
        
        .contact-item input {
            margin-right: 10px;
        }
        
        .ai-section {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
        }
        
        .ai-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .ai-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: var(--border-radius);
            backdrop-filter: blur(10px);
        }
        
        .ai-card h4 {
            color: white;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .ai-card h4 i {
            font-size: 1.2rem;
        }
        
        .prediction-meter {
            height: 10px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
            margin: 10px 0;
            overflow: hidden;
        }
        
        .prediction-fill {
            height: 100%;
            background: white;
            border-radius: 5px;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        
        .tab {
            padding: 12px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
        }
        
        .tab.active {
            border-bottom: 3px solid var(--primary);
            color: var(--primary);
            font-weight: 500;
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .notification {
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .notification i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .notification-success {
            background-color: #e8f5e9;
            color: var(--success);
        }
        
        .notification-error {
            background-color: #ffebee;
            color: var(--danger);
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
        }
        
        .badge-danger {
            background-color: var(--danger);
            color: white;
        }
        
        .badge-warning {
            background-color: var(--warning);
            color: white;
        }
        
        .badge-info {
            background-color: var(--info);
            color: white;
        }
        
        .badge-success {
            background-color: var(--success);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="page-title">
                <i class="fas fa-bell"></i>
                <h1>Alerts Management</h1>
            </div>
            <p>Monitor water hyacinth alerts and manage notifications</p>
        </header>
        
        <div class="ai-section">
            <h2>AI-Powered Alert Insights</h2>
            <p>Our AI system analyzes historical data and current conditions to predict and optimize alerts</p>
            
            <div class="ai-features">
                <div class="ai-card">
                    <h4><i class="fas fa-brain"></i> Predictive Analysis</h4>
                    <p>High probability of new infestation in Winam Gulf within 7 days</p>
                    <div class="prediction-meter">
                        <div class="prediction-fill" style="width: 85%"></div>
                    </div>
                    <small>85% confidence</small>
                </div>
                
                <div class="ai-card">
                    <h4><i class="fas fa-robot"></i> Smart Recommendations</h4>
                    <p>Recommend increasing monitoring frequency in Nairobi Dam based on recent growth patterns</p>
                </div>
                
                <div class="ai-card">
                    <h4><i class="fas fa-chart-line"></i> Trend Analysis</h4>
                    <p>Hyacinth growth has increased by 22% month-over-month in Lake Victoria</p>
                </div>
            </div>
        </div>
        
        <div class="tabs">
            <div class="tab active" onclick="switchTab('current-alerts')">Current Alerts</div>
            <div class="tab" onclick="switchTab('send-alert')">Send New Alert</div>
            <div class="tab" onclick="switchTab('alert-settings')">Alert Settings</div>
            <div class="tab" onclick="switchTab('contacts')">Manage Contacts</div>
        </div>
        
        <div id="current-alerts" class="tab-content active">
            <div class="card">
                <h3>Active Alerts <span class="badge badge-danger">3 Critical</span></h3>
                
                <div class="alert-item alert-danger">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">High Alert - Lake Victoria</div>
                        <div class="alert-desc">Extreme hyacinth density detected in Winam Gulf. Navigation may be impaired.</div>
                        <div class="alert-time">Posted 2 hours ago</div>
                    </div>
                </div>
                
                <div class="alert-item alert-warning">
                    <div class="alert-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">Medium Alert - Nairobi Dam</div>
                        <div class="alert-desc">Growing infestation covering approximately 40% of water surface.</div>
                        <div class="alert-time">Posted 5 hours ago</div>
                    </div>
                </div>
                
                <div class="alert-item alert-info">
                    <div class="alert-icon">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">Monitoring Notice - Masinga Reservoir</div>
                        <div class="alert-desc">New sensors deployed. Expect increased data accuracy in this region.</div>
                        <div class="alert-time">Posted 1 day ago</div>
                    </div>
                </div>
                
                <h3 style="margin-top: 30px;">Recent Alert History</h3>
                
                <div class="alert-item alert-success">
                    <div class="alert-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="alert-content">
                        <div class="alert-title">Resolved - Lake Naivasha</div>
                        <div class="alert-desc">Hyacinth infestation cleared after cleanup initiative.</div>
                        <div class="alert-time">Resolved 2 days ago</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="send-alert" class="tab-content">
            <div class="card">
                <h3>Create New Alert</h3>
                
                <div class="notification notification-success">
                    <i class="fas fa-lightbulb"></i>
                    <div>AI Suggestion: Based on recent data, consider sending a warning alert for Tana River Basin</div>
                </div>
                
                <form id="new-alert-form">
                    <div class="form-group">
                        <label for="alert-level">Alert Level</label>
                        <select id="alert-level" class="form-control">
                            <option value="high">High Priority</option>
                            <option value="medium">Medium Priority</option>
                            <option value="low">Low Priority</option>
                            <option value="info">Informational</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="alert-region">Affected Region</label>
                        <select id="alert-region" class="form-control">
                            <option value="lake-victoria">Lake Victoria</option>
                            <option value="nairobi">Nairobi Dam</option>
                            <option value="naivasha">Lake Naivasha</option>
                            <option value="masinga">Masinga Reservoir</option>
                            <option value="tana">Tana River Basin</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="alert-title">Alert Title</label>
                        <input type="text" id="alert-title" class="form-control" placeholder="Enter alert title">
                    </div>
                    
                    <div class="form-group">
                        <label for="alert-message">Alert Message</label>
                        <textarea id="alert-message" class="form-control" placeholder="Describe the alert in detail"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Send To</label>
                        <div class="contacts-list">
                            <div class="contact-item">
                                <input type="checkbox" id="contact1" checked>
                                <label for="contact1">Fisheries Department (fisheries@example.com)</label>
                            </div>
                            <div class="contact-item">
                                <input type="checkbox" id="contact2" checked>
                                <label for="contact2">Marine Authority (marine@example.com)</label>
                            </div>
                            <div class="contact-item">
                                <input type="checkbox" id="contact3" checked>
                                <label for="contact3">Local Community (community@example.com)</label>
                            </div>
                            <div class="contact-item">
                                <input type="checkbox" id="contact4">
                                <label for="contact4">Research Team (research@example.com)</label>
                            </div>
                            <div class="contact-item">
                                <input type="checkbox" id="contact5">
                                <label for="contact5">News Outlets (media@example.com)</label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button type="button" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Alert
                        </button>
                        <button type="button" class="btn btn-success">
                            <i class="fas fa-robot"></i> AI Generate Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div id="alert-settings" class="tab-content">
            <div class="grid-container">
                <div class="card">
                    <h3>Alert Preferences</h3>
                    
                    <form>
                        <div class="form-group">
                            <label for="alert-type">Alert Type</label>
                            <select id="alert-type" class="form-control">
                                <option value="all">All Alerts</option>
                                <option value="high">High Priority Only</option>
                                <option value="medium">Medium and High Priority</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="regions">Regions to Monitor</label>
                            <select id="regions" class="form-control" multiple>
                                <option value="lake-victoria" selected>Lake Victoria</option>
                                <option value="nairobi" selected>Nairobi Dam</option>
                                <option value="naivasha" selected>Lake Naivasha</option>
                                <option value="masinga" selected>Masinga Reservoir</option>
                                <option value="tana" selected>Tana River Basin</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="notification-method">Notification Method</label>
                            <select id="notification-method" class="form-control">
                                <option value="sms">SMS Only</option>
                                <option value="email">Email Only</option>
                                <option value="both">SMS and Email</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number for Alerts</label>
                            <input type="tel" id="phone" class="form-control" placeholder="+254 XXX XXX XXX">
                        </div>
                        
                        <button type="button" class="btn btn-primary">Save Alert Preferences</button>
                    </form>
                </div>
                
                <div class="card">
                    <h3>AI Alert Optimization</h3>
                    <p>Our AI system learns from your alert management patterns to reduce unnecessary notifications.</p>
                    
                    <div class="form-group">
                        <label for="ai-frequency">AI Recommendation Frequency</label>
                        <select id="ai-frequency" class="form-control">
                            <option value="high">High (Real-time)</option>
                            <option value="medium" selected>Medium (Daily digest)</option>
                            <option value="low">Low (Weekly summary)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="ai-threshold">Alert Prediction Threshold</label>
                        <select id="ai-threshold" class="form-control">
                            <option value="90">High (90% confidence)</option>
                            <option value="75" selected>Medium (75% confidence)</option>
                            <option value="60">Low (60% confidence)</option>
                        </select>
                    </div>
                    
                    <div class="notification notification-success">
                        <i class="fas fa-check-circle"></i>
                        <div>AI optimization is currently active and has reduced unnecessary alerts by 37%</div>
                    </div>
                    
                    <button type="button" class="btn btn-primary">Save AI Preferences</button>
                </div>
            </div>
        </div>
        
        <div id="contacts" class="tab-content">
            <div class="card">
                <h3>Manage Contacts</h3>
                
                <div class="notification notification-info">
                    <i class="fas fa-info-circle"></i>
                    <div>These contacts will receive alerts based on your notification preferences</div>
                </div>
                
                <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                    <thead>
                        <tr style="border-bottom: 2px solid #eee;">
                            <th style="text-align: left; padding: 12px;">Name</th>
                            <th style="text-align: left; padding: 12px;">Email</th>
                            <th style="text-align: left; padding: 12px;">Phone</th>
                            <th style="text-align: left; padding: 12px;">Region</th>
                            <th style="text-align: left; padding: 12px;">Alert Types</th>
                            <th style="text-align: center; padding: 12px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">Fisheries Department</td>
                            <td style="padding: 12px;">fisheries@example.com</td>
                            <td style="padding: 12px;">+254 700 123456</td>
                            <td style="padding: 12px;">All</td>
                            <td style="padding: 12px;">High, Medium</td>
                            <td style="padding: 12px; text-align: center;">
                                <button class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">Marine Authority</td>
                            <td style="padding: 12px;">marine@example.com</td>
                            <td style="padding: 12px;">+254 700 654321</td>
                            <td style="padding: 12px;">Lake Victoria</td>
                            <td style="padding: 12px;">High</td>
                            <td style="padding: 12px; text-align: center;">
                                <button class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;">Local Community</td>
                            <td style="padding: 12px;">community@example.com</td>
                            <td style="padding: 12px;">+254 710 112233</td>
                            <td style="padding: 12px;">Nairobi Dam</td>
                            <td style="padding: 12px;">High, Medium, Low</td>
                            <td style="padding: 12px; text-align: center;">
                                <button class="btn btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger" style="padding: 5px 10px; font-size: 0.8rem;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                
                <h3 style="margin-top: 30px;">Add New Contact</h3>
                
                <form>
                    <div class="grid-container" style="grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="contact-name">Name</label>
                            <input type="text" id="contact-name" class="form-control" placeholder="Contact name">
                        </div>
                        
                        <div class="form-group">
                            <label for="contact-email">Email</label>
                            <input type="email" id="contact-email" class="form-control" placeholder="Email address">
                        </div>
                        
                        <div class="form-group">
                            <label for="contact-phone">Phone</label>
                            <input type="tel" id="contact-phone" class="form-control" placeholder="Phone number">
                        </div>
                        
                        <div class="form-group">
                            <label for="contact-region">Region</label>
                            <select id="contact-region" class="form-control">
                                <option value="all">All Regions</option>
                                <option value="lake-victoria">Lake Victoria</option>
                                <option value="nairobi">Nairobi Dam</option>
                                <option value="naivasha">Lake Naivasha</option>
                                <option value="masinga">Masinga Reservoir</option>
                                <option value="tana">Tana River Basin</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Alert Types</label>
                        <div style="display: flex; gap: 20px;">
                            <label style="display: flex; align-items: center;">
                                <input type="checkbox" style="margin-right: 8px;"> High Priority
                            </label>
                            <label style="display: flex; align-items: center;">
                                <input type="checkbox" style="margin-right: 8px;"> Medium Priority
                            </label>
                            <label style="display: flex; align-items: center;">
                                <input type="checkbox" style="margin-right: 8px;"> Low Priority
                            </label>
                            <label style="display: flex; align-items: center;">
                                <input type="checkbox" style="margin-right: 8px;"> Informational
                            </label>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-primary">Add Contact</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabId).classList.add('active');
            
            // Update active tab
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Find the tab that was clicked and make it active
            document.querySelectorAll('.tab').forEach(tab => {
                if (tab.textContent === document.querySelector(`[onclick="switchTab('${tabId}')"]`).textContent) {
                    tab.classList.add('active');
                }
            });
        }
        
        // Simulate AI message generation
        document.querySelector('.btn-success').addEventListener('click', function() {
            const alertLevel = document.getElementById('alert-level').value;
            const region = document.getElementById('alert-region').value;
            
            let message = '';
            
            if (alertLevel === 'high') {
                message = `URGENT: High density water hyacinth infestation detected in ${region}. Immediate action required. Avoid navigation in affected areas.`;
            } else if (alertLevel === 'medium') {
                message = `WARNING: Growing water hyacinth infestation observed in ${region}. Monitoring advised.`;
            } else {
                message = `INFO: Water hyacinth presence detected in ${region}. No immediate action needed.`;
            }
            
            document.getElementById('alert-message').value = message;
        });
    </script>
</body>
</html>