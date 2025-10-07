<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barclays Online Banking</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #00AEEF;
            --primary-dark: #0084B8;
            --primary-light: #E6F7FD;
            --secondary: #1E3A5F;
            --accent: #FF6B00;
            --text: #333333;
            --text-light: #666666;
            --text-lighter: #999999;
            --background: #F5F7FA;
            --white: #FFFFFF;
            --success: #28A745;
            --warning: #FFC107;
            --danger: #DC3545;
            --border: #E0E0E0;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        body {
            background-color: var(--background);
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 240px;
            background: var(--white);
            box-shadow: var(--shadow);
            z-index: 100;
            display: flex;
            flex-direction: column;
        }

        .logo {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }

        .logo i {
            font-size: 1.8rem;
            color: var(--primary);
        }

        .nav-menu {
            flex: 1;
            padding: 20px 0;
        }

        .nav-item {
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--text-light);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-item:hover, .nav-item.active {
            background-color: var(--primary-light);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .nav-item i {
            width: 20px;
            text-align: center;
        }

        .user-section {
            padding: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
        }

        .user-info h3 {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .user-info p {
            font-size: 0.8rem;
            color: var(--text-lighter);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: auto;
        }

        .top-bar {
            background: var(--white);
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: var(--background);
            border-radius: 20px;
            padding: 8px 16px;
            width: 300px;
        }

        .search-bar input {
            border: none;
            background: transparent;
            padding: 4px 8px;
            width: 100%;
            outline: none;
        }

        .search-bar i {
            color: var(--text-lighter);
        }

        .top-actions {
            display: flex;
            gap: 20px;
        }

        .action-icon {
            position: relative;
            color: var(--text-light);
            cursor: pointer;
        }

        .action-icon:hover {
            color: var(--primary);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Dashboard Content */
        .dashboard {
            padding: 24px;
            flex: 1;
        }

        .welcome-section {
            margin-bottom: 24px;
        }

        .welcome-section h1 {
            font-size: 1.8rem;
            margin-bottom: 8px;
        }

        .welcome-section p {
            color: var(--text-light);
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 24px;
        }

        .card {
            background: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 20px;
            transition: transform 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 16px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .card-actions {
            color: var(--text-lighter);
        }

        .account-card {
            border-left: 4px solid var(--primary);
        }

        .balance {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .account-number {
            color: var(--text-lighter);
            font-size: 0.9rem;
        }

        .account-actions {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary-light);
        }

        .transaction-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }

        .transaction-item:last-child {
            border-bottom: none;
        }

        .transaction-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .transaction-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
        }

        .transaction-icon.income {
            background: var(--success);
        }

        .transaction-icon.expense {
            background: var(--danger);
        }

        .transaction-details h4 {
            font-size: 0.95rem;
            margin-bottom: 4px;
        }

        .transaction-details p {
            font-size: 0.8rem;
            color: var(--text-lighter);
        }

        .transaction-amount {
            font-weight: 600;
        }

        .transaction-amount.positive {
            color: var(--success);
        }

        .transaction-amount.negative {
            color: var(--danger);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .action-card {
            text-align: center;
            padding: 20px 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .action-card:hover {
            background: var(--primary-light);
            border-radius: 8px;
        }

        .action-icon-large {
            width: 50px;
            height: 50px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            color: var(--primary);
            font-size: 1.2rem;
        }

        .action-card p {
            font-size: 0.9rem;
            font-weight: 600;
        }

        .spending-chart {
            height: 200px;
            display: flex;
            align-items: flex-end;
            gap: 12px;
            margin-top: 20px;
        }

        .chart-bar {
            flex: 1;
            background: var(--primary-light);
            border-radius: 4px 4px 0 0;
            position: relative;
            transition: all 0.3s;
        }

        .chart-bar:hover {
            background: var(--primary);
        }

        .chart-bar-label {
            position: absolute;
            bottom: -25px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .security-status {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
            padding: 12px;
            background: var(--primary-light);
            border-radius: 8px;
        }

        .security-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .sidebar {
                width: 70px;
            }
            
            .logo h1, .nav-item span, .user-info {
                display: none;
            }
            
            .logo {
                justify-content: center;
                padding: 20px 0;
            }
            
            .nav-item {
                justify-content: center;
                padding: 16px 0;
            }
            
            .user-section {
                justify-content: center;
            }
            
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                flex-direction: row;
                justify-content: space-between;
            }
            
            .logo {
                border-bottom: none;
            }
            
            .nav-menu {
                display: flex;
                padding: 0;
            }
            
            .nav-item {
                border-left: none;
                border-bottom: 3px solid transparent;
            }
            
            .nav-item.active, .nav-item:hover {
                border-left: none;
                border-bottom-color: var(--primary);
            }
            
            .user-section {
                border-top: none;
            }
            
            .cards-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        @media (max-width: 576px) {
            .top-bar {
                flex-direction: column;
                gap: 16px;
            }
            
            .search-bar {
                width: 100%;
            }
            
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .nav-menu {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar Navigation -->
        <div class="sidebar">
            <div class="logo">
                <i class="fas fa-university"></i>
                <h1>Barclays Online</h1>
            </div>
            
            <div class="nav-menu">
                <a href="#" class="nav-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Transactions</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-piggy-bank"></i>
                    <span>Savings</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-credit-card"></i>
                    <span>Cards</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Investments</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-file-invoice"></i>
                    <span>Statements</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-headset"></i>
                    <span>Support</span>
                </a>
            </div>
            
            <div class="user-section">
                <div class="user-avatar">JS</div>
                <div class="user-info">
                    <h3>John Smith</h3>
                    <p>Last login: Today, 09:24</p>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar">
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search transactions, accounts...">
                </div>
                
                <div class="top-actions">
                    <div class="action-icon">
                        <i class="fas fa-bell"></i>
                        <div class="notification-badge">3</div>
                    </div>
                    <div class="action-icon">
                        <i class="fas fa-envelope"></i>
                        <div class="notification-badge">1</div>
                    </div>
                    <div class="action-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Content -->
            <div class="dashboard">
                <div class="welcome-section">
                    <h1>Good morning, John</h1>
                    <p>Here's an overview of your finances</p>
                </div>
                
                <div class="cards-grid">
                    <!-- Account Summary Card -->
                    <div class="card account-card">
                        <div class="card-header">
                            <h2 class="card-title">Current Account</h2>
                            <div class="card-actions">
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                        </div>
                        <div class="balance">£4,582.36</div>
                        <p class="account-number">Account: •••• 5832</p>
                        <div class="account-actions">
                            <button class="btn btn-primary">Transfer</button>
                            <button class="btn btn-outline">Pay Bills</button>
                        </div>
                    </div>
                    
                    <!-- Savings Account Card -->
                    <div class="card account-card">
                        <div class="card-header">
                            <h2 class="card-title">Savings Account</h2>
                            <div class="card-actions">
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                        </div>
                        <div class="balance">£12,450.80</div>
                        <p class="account-number">Account: •••• 7219</p>
                        <div class="account-actions">
                            <button class="btn btn-primary">Add Funds</button>
                            <button class="btn btn-outline">View Goals</button>
                        </div>
                    </div>
                    
                    <!-- Credit Card Card -->
                    <div class="card account-card">
                        <div class="card-header">
                            <h2 class="card-title">Credit Card</h2>
                            <div class="card-actions">
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                        </div>
                        <div class="balance">£1,245.50</div>
                        <p class="account-number">Card: •••• 4291</p>
                        <div class="account-actions">
                            <button class="btn btn-primary">Pay Now</button>
                            <button class="btn btn-outline">View Statement</button>
                        </div>
                    </div>
                </div>
                
                <div class="cards-grid">
                    <!-- Recent Transactions -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Recent Transactions</h2>
                            <div class="card-actions">
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                        </div>
                        
                        <div class="transaction-list">
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <div class="transaction-icon expense">
                                        <i class="fas fa-shopping-bag"></i>
                                    </div>
                                    <div class="transaction-details">
                                        <h4>Tesco Superstore</h4>
                                        <p>Today, 10:24 AM</p>
                                    </div>
                                </div>
                                <div class="transaction-amount negative">-£42.50</div>
                            </div>
                            
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <div class="transaction-icon income">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="transaction-details">
                                        <h4>Salary Deposit</h4>
                                        <p>Yesterday</p>
                                    </div>
                                </div>
                                <div class="transaction-amount positive">+£2,850.00</div>
                            </div>
                            
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <div class="transaction-icon expense">
                                        <i class="fas fa-home"></i>
                                    </div>
                                    <div class="transaction-details">
                                        <h4>Mortgage Payment</h4>
                                        <p>28 Oct 2023</p>
                                    </div>
                                </div>
                                <div class="transaction-amount negative">-£1,250.00</div>
                            </div>
                            
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <div class="transaction-icon expense">
                                        <i class="fas fa-bolt"></i>
                                    </div>
                                    <div class="transaction-details">
                                        <h4>Utility Bill</h4>
                                        <p>26 Oct 2023</p>
                                    </div>
                                </div>
                                <div class="transaction-amount negative">-£86.30</div>
                            </div>
                            
                            <div class="transaction-item">
                                <div class="transaction-info">
                                    <div class="transaction-icon income">
                                        <i class="fas fa-hand-holding-usd"></i>
                                    </div>
                                    <div class="transaction-details">
                                        <h4>Freelance Payment</h4>
                                        <p>24 Oct 2023</p>
                                    </div>
                                </div>
                                <div class="transaction-amount positive">+£450.00</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Quick Actions</h2>
                        </div>
                        
                        <div class="quick-actions">
                            <div class="action-card">
                                <div class="action-icon-large">
                                    <i class="fas fa-exchange-alt"></i>
                                </div>
                                <p>Transfer</p>
                            </div>
                            
                            <div class="action-card">
                                <div class="action-icon-large">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <p>Pay</p>
                            </div>
                            
                            <div class="action-card">
                                <div class="action-icon-large">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                                <p>Statements</p>
                            </div>
                            
                            <div class="action-card">
                                <div class="action-icon-large">
                                    <i class="fas fa-shield-alt"></i>
                                </div>
                                <p>Security</p>
                            </div>
                        </div>
                        
                        <div class="security-status">
                            <div class="security-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div>
                                <h4>Security Status: Protected</h4>
                                <p>Last verified: Today, 09:24</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="cards-grid">
                    <!-- Spending Overview -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Spending Overview</h2>
                            <div class="card-actions">
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                        </div>
                        
                        <div class="spending-chart">
                            <div class="chart-bar" style="height: 70%;">
                                <div class="chart-bar-label">Mon</div>
                            </div>
                            <div class="chart-bar" style="height: 40%;">
                                <div class="chart-bar-label">Tue</div>
                            </div>
                            <div class="chart-bar" style="height: 60%;">
                                <div class="chart-bar-label">Wed</div>
                            </div>
                            <div class="chart-bar" style="height: 90%;">
                                <div class="chart-bar-label">Thu</div>
                            </div>
                            <div class="chart-bar" style="height: 50%;">
                                <div class="chart-bar-label">Fri</div>
                            </div>
                            <div class="chart-bar" style="height: 30%;">
                                <div class="chart-bar-label">Sat</div>
                            </div>
                            <div class="chart-bar" style="height: 20%;">
                                <div class="chart-bar-label">Sun</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Financial Goals -->
                    <div class="card">
                        <div class="card-header">
                            <h2 class="card-title">Financial Goals</h2>
                            <div class="card-actions">
                                <i class="fas fa-ellipsis-h"></i>
                            </div>
                        </div>
                        
                        <div class="goal-item">
                            <h4>Emergency Fund</h4>
                            <p>Target: £5,000 • Saved: £3,200</p>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 64%;"></div>
                            </div>
                        </div>
                        
                        <div class="goal-item" style="margin-top: 20px;">
                            <h4>Holiday Savings</h4>
                            <p>Target: £2,500 • Saved: £1,800</p>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 72%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple interactivity for the dashboard
        document.addEventListener('DOMContentLoaded', function() {
            // Chart bars animation
            const chartBars = document.querySelectorAll('.chart-bar');
            chartBars.forEach(bar => {
                const originalHeight = bar.style.height;
                bar.style.height = '0%';
                
                setTimeout(() => {
                    bar.style.height = originalHeight;
                }, 300);
            });
            
            // Progress bars animation
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach(bar => {
                const originalWidth = bar.style.width;
                bar.style.width = '0%';
                
                setTimeout(() => {
                    bar.style.width = originalWidth;
                }, 600);
            });
            
            // Notification badges click handler
            const notificationBadges = document.querySelectorAll('.notification-badge');
            notificationBadges.forEach(badge => {
                badge.addEventListener('click', function(e) {
                    e.stopPropagation();
                    this.style.display = 'none';
                });
            });
            
            // Quick action cards
            const actionCards = document.querySelectorAll('.action-card');
            actionCards.forEach(card => {
                card.addEventListener('click', function() {
                    const actionText = this.querySelector('p').textContent;
                    alert(`You selected: ${actionText}`);
                });
            });
        });
        
        // Progress bar styles
        const style = document.createElement('style');
        style.textContent = `
            .progress-bar {
                height: 8px;
                background: #E0E0E0;
                border-radius: 4px;
                margin-top: 8px;
                overflow: hidden;
            }
            
            .progress-fill {
                height: 100%;
                background: var(--primary);
                border-radius: 4px;
                transition: width 1s ease-in-out;
            }
            
            .goal-item {
                margin-bottom: 20px;
            }
            
            .goal-item h4 {
                font-size: 1rem;
                margin-bottom: 4px;
            }
            
            .goal-item p {
                font-size: 0.85rem;
                color: var(--text-light);
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>