<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dropdown Example</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <style>
        .displayasideout{
            display: flex;
        }
        
        /* Mobile Sidebar Styles */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100vh;
            background: white;
            z-index: 1000;
            transition: left 0.3s ease;
            overflow: hidden;
        }
        
        .mobile-sidebar.active {
            left: 0;
        }
        
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        .sidebar-level {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: white;
            transition: transform 0.3s ease;
            overflow-y: auto;
            padding: 20px;
        }
        
        .sidebar-level.main-level {
            transform: translateX(0);
        }
        
        .sidebar-level.sub-level {
            transform: translateX(100%);
        }
        
        .sidebar-level.active {
            transform: translateX(0);
        }
        
        .sidebar-level.previous {
            transform: translateX(-100%);
        }
        
        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .close-sidebar {
            background: none;
            border: none;
            font-size: 24px;
            color: #006DE3;
            cursor: pointer;
        }
        
        .back-button {
            background: none;
            border: none;
            font-size: 16px;
            color: #006DE3;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0;
            margin-bottom: 20px;
        }
        
        .mobile-nav-links {
            display: flex;
            flex-direction: column;
            gap: 0;
        }
        
        .mobile-nav-link {
            color: #006DE3;
            font-weight: bold;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .mobile-nav-link:hover {
            color: #004da0;
        }
        
        .mobile-nav-link::after {
            content: "›";
            font-size: 20px;
            color: #006DE3;
        }
        
        .sub-level-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #006DE3;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #006DE3;
        }
        
        .sub-section {
            margin-bottom: 25px;
        }
        
        .sub-section h6 {
            color: #333;
            font-weight: 600;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .sub-section a {
            display: block;
            color: #666;
            padding: 8px 0;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .sub-section a:hover {
            color: #006DE3;
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <header>
        <div class="h-leftside">
            <div class="logoimage">
                <img class="image1" src="./images/Eagle_RGB_Cyan_Large.svg" alt="logo">
                <img class="image2" src="./images/barclayslogo.svg" alt="logo">
            </div>
            <span class="dropdown z-3">
               <p id="dropdown-selected">Personal</p>
               <p class="greaterthan">&gt;</p>
               <div class="options-h">
                    <!-- Same-page dynamic options -->
                    <a href="#" data-value="personal" data-target="samepage">Personal</a>
                    <a href="#" data-value="premier" data-target="samepage">Premier</a>
                    <a href="#" data-value="business" data-target="samepage">Business</a>

                    <!-- Open in new tab -->
                    <a href="./content/wealth.html" data-value="wealth" data-target="newtab" target="_blank">Wealth Management</a>
                    <a href="./content/corporate.html" data-value="corporate" data-target="newtab" target="_blank">Corporate</a>
                    <a href="./content/private.html" data-value="private" data-target="newtab" target="_blank">Private Bank</a>
                    <a href="./content/international.html" data-value="international" data-target="newtab" target="_blank">International Banking</a>
                </div>
            </span>
        </div>

        <div class="h-rightside">
            <div><img src="./icons/phone-flip (1).png" alt=""><a  href="./headerlinks/generalcontactuspage.html">Contact Us</a></div>
            <div><img src="./icons/marker.png" alt=""><a>Find Barclays</a></div>
            <a class="h-login" href="./login.html">Log in</a>
        </div>

        <!-- HAMBURGER -->
        <div class="hamburger">
            <div class="stickholder">
                <div class="stick1 stick"></div>
                <div class="stick2 stick"></div>
                <div class="stick3 stick"></div>
            </div>
            <p class="hamburgertextx">Menu</p>
        </div>
    </header>

    <!-- MOBILE SIDEBAR -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <!-- Main Level -->
        <div class="sidebar-level main-level active" id="mainLevel">
            <div class="sidebar-header">
                <div class="logoimage">
                    <img class="image1" src="./images/Eagle_RGB_Cyan_Large.svg" alt="logo" style="width: 30px;">
                    <img class="image2" src="./images/barclayslogo.svg" alt="logo" style="width: 120px;">
                </div>
                <button class="close-sidebar" id="closeSidebar">&times;</button>
            </div>
            
            <div class="mobile-nav-links" id="mobileNavLinks">
                <!-- Dynamic mobile navigation links will be inserted here -->
            </div>
        </div>

        <!-- Sub Level Container -->
        <div class="sidebar-level sub-level" id="subLevelContainer">
            <!-- Dynamic sub-level content will be inserted here -->
        </div>
    </div>
    
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT DISPLAY -->
    <div id="contentDisplay" style="margin-top:20px;"></div>

    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    <script>
        // Hamburger menu functionality
        const hamburger = document.querySelector(".hamburger");
        const hamburgertext = document.querySelector(".hamburgertextx");
        const stick1 = document.querySelector(".stick1");
        const stick2 = document.querySelector(".stick2");
        const stick3 = document.querySelector(".stick3");
        const sticks = document.querySelectorAll(".stick");
        const mobileSidebar = document.getElementById("mobileSidebar");
        const sidebarOverlay = document.getElementById("sidebarOverlay");
        const closeSidebar = document.getElementById("closeSidebar");
        const mainLevel = document.getElementById("mainLevel");
        const subLevelContainer = document.getElementById("subLevelContainer");

        let ishamburgertext = true;

        hamburger.addEventListener("click", () => {
            sticks.forEach(stick => {
                stick.classList.toggle("position");
            });
            stick1.classList.toggle("r40"); 
            stick3.classList.toggle("r-40"); 
            stick2.classList.toggle("opacityo"); 

            if (ishamburgertext) {
                hamburgertext.textContent = "Close";
                mobileSidebar.classList.add("active");
                sidebarOverlay.classList.add("active");
                ishamburgertext = !ishamburgertext;
            } else {
                closeMobileSidebar();
            }
        });

        closeSidebar.addEventListener("click", closeMobileSidebar);
        sidebarOverlay.addEventListener("click", closeMobileSidebar);

        function closeMobileSidebar() {
            mobileSidebar.classList.remove("active");
            sidebarOverlay.classList.remove("active");
            hamburgertext.textContent = "Menu";
            sticks.forEach(stick => stick.classList.remove("position"));
            stick1.classList.remove("r40");
            stick3.classList.remove("r-40");
            stick2.classList.remove("opacityo");
            ishamburgertext = true;
            
            // Reset to main level when closing
            showMainLevel();
        }

        function showMainLevel() {
            mainLevel.classList.add('active');
            mainLevel.classList.remove('previous');
            subLevelContainer.classList.remove('active');
            subLevelContainer.classList.add('sub-level');
        }

        function showSubLevel(content) {
            mainLevel.classList.remove('active');
            mainLevel.classList.add('previous');
            subLevelContainer.innerHTML = content;
            subLevelContainer.classList.remove('sub-level');
            subLevelContainer.classList.add('active');
        }
    </script>

    <script>
        const contentDisplay = document.getElementById("contentDisplay");
        const mobileNavLinks = document.getElementById("mobileNavLinks");

        // COMPLETE Menu data structure for ALL banking types WITH URL PLACEHOLDERS FOR EVERY LINK
        const menuData = {
            'personal': {
                'accounts': {
                    title: 'Accounts',
                    sections: [
                        {
                            title: 'Accounts',
                            links: [
                                { label: 'Company current accounts', href: 'headerlinks/compareoriginal.html' },
                                { label: 'Barclays Bank Account', href: 'headerlinks/comparecurrentaccount.html' },
                                { label: 'Premier Current Account', href: 'headerlinks/premierpageiii.html' },
                                { label: 'Joint Bank Account', href: 'headerlinks/jointaccount.html' },
                                { label: 'Student Bank Account', href: 'headerlinks/studentaccount.html' },
                            ]
                        },
                        {
                            title: 'Reward',
                            links: [
                                { label: 'Barclays Avios Rewards', href: 'headerlinks/barclaysavios.html' },
                                { label: 'Barclays Bank Account + Blue Reward', href: 'headerlinks/bluereward.html' }
                            ]
                        },
                        {
                            title: 'Tools and services',
                            links: [
                                { label: 'Barclays app', href: 'headerlinks/getapp.html' },
                            
                            ]
                        },
                        {
                            title: 'Help',
                            links: [
                                { label: 'Current account FAQs', href: 'headerlinks/currenthelp.html' },
                            ]
                        }
                    ]
                },
                'mortgages': {
                    title: 'Mortgages',
                    sections: [
                        {
                            title: 'Mortgages',
                            links: [
                                { label: 'Compare mortgages', href: 'headerlinks/mortagecompare.html' },
                                { label: 'Buying to let', href: 'headerlinks/buytolet.html' },
                                { label: 'Shared ownership', href: 'headerlinks/jointaccount.html' },
                                { label: 'Help to buy', href: 'headerlinks/helptobuy.html' },

                            ]
                        },
                        {
                            title: 'Tools and Services',
                            links: [
                                { label: 'All mortgage services', href: 'headerlinks/allmortgageservicess.html' },
                            ]
                        },
                        {
                            title: 'Help',
                            links: [
                                { label: 'Mortgage FAQs', href: 'headerlinks/mortgagefaqs.html' },
                            ]
                        }
                    ]
                },
                'loans': {
                    title: 'Loans',
                    sections: [
                        {
                            title: 'Loans',
                            links: [
                                { label: 'Compare loans', href: 'headerlinks/compareloan.html' },
                            ]
                        },
                        {
                            title: 'Tools and services',
                            links: [
                              { label: 'Car loans', href: 'headerlinks/carloan.html' },
                            ]
                        },
                        {
                            title: 'Help',
                            links: [
                                { label: 'Loan FAQs', href: 'headerlinks/loanfaqs.html' },
                            ]
                        }
                    ]
                },
                'credit-cards': {
                    title: 'Credit cards',
                    sections: [
                        {
                            title: 'Credit cards',
                            links: [
                                { label: 'Compare credit cards', href: 'headerlinks/comparecreditcards.html' },
                            ]
                        },
                        {
                            title: 'Tools and services',
                            links: [
                               { label: 'Purchase offer credit cards', href: 'headerlinks/purchaseoffer.html' },
                            ]
                        },
                        {
                            title: 'Help',
                            links: [
                                { label: 'What does APR mean?', href: 'headerlinks/aprmaning.html' },
                            ]
                        }
                    ]
                },
                'savings': {
                    title: 'Savings accounts',
                    sections: [
                        {
                            title: 'Savings accounts',
                            links: [
                                { label: 'Compare savings accounts', href: 'headerlinks/comparesavings.html' },

                            ]
                        },
                        {
                            title: 'Insight',
                            links: [
                                { label: 'Should you save or invest', href: 'headerlinks/guidetosaving,html' },
                            ]
                        },
                        {
                            title: 'Tools and services',
                            links: [
                                { label: 'All interest rates', href: 'headerlinks/allinterestrate.html' }
                            ]
                        },
                        {
                            title: 'Help',
                            links: [
                                { label: 'Savings FAQs', href: 'headerlinks/savingsfaq.html' },
                            ]
                        }
                    ]
                },
                'investment': {
                    title: 'Investment accounts',
                    sections: [
                        {
                            title: 'Investment accounts',
                            links: [
                                { label: 'Investment (Stocks and shares) ISA', href: 'headerlinks/investmentsstocks.html' },
                            ]
                        },
                        {
                            title: 'Insight',
                            links: [
                                { label: 'Should you save or invest', href: 'headerlinks/guidetosaving.html' },
                            ]
                        },
                        {
                            title: 'Help',
                            links: [
                                { label: 'Investment FAQs', href: 'headerlinks/investmentfaqs.html' },
                                { label: 'New to investing', href: 'headerlinks/guidetosaving.html' },
                            ]
                        }
                    ]
                },
                'insurance': {
                    title: 'Insurance',
                    sections: [
                        {
                            title: 'Insurance',
                            links: [
                                { label: 'Compare life insurance', href: 'headerlinks/compareinsurance.html' },
                               
                            ]
                        },
                        {
                            title: 'Tools and services',
                            links: [

                                { label: 'Tips for travel', href: 'headerlinks/insuracncetravel.html' }
                            ]
                        },
                        {
                            title: 'Help',
                            links: [
                                { label: 'Life insurance FAQs', href: 'headerlinks/insurancefaqs.html' },
                            ]
                        }
                    ]
                },
                'ways-to-bank': {
                    title: 'Access to banking',
                    sections: [
                        {
                            title: 'Access to banking',
                            links: [
                                { label: 'All ways to bank', href: 'REPLACE_WITH_ALL_WAYS_TO_BANK_URL' }
                            ]
                        }
                    ]
                },
                'help-and-support': {
                    title: 'Help and Support',
                    sections: [
                       
                        {
                            title: 'Finances',
                            links: [
                                { label: 'Money management', href: 'REPLACE_WITH_MONEY_MANAGEMENT_GUIDE_URL' },
                                { label: 'Money tips and tools', href: 'REPLACE_WITH_MONEY_TIPS_URL' },
                                { label: 'Spending within your means', href: 'REPLACE_WITH_SPENDING_WITHIN_MEANS_URL' },
                                { label: 'Create a budget plan', href: 'REPLACE_WITH_BUDGET_PLAN_URL' },
                                { label: 'Could you save money being more sustainable', href: 'REPLACE_WITH_SUSTAINABLE_SAVING_URL' }
                            ]
                        }
                    ]
                }
            },
            'premier': {
                'accounts': {
                    title: 'Premier Accounts',
                    sections: [
                        {
                            title: 'Premium Banking',
                            links: [
                                { label: 'Premier Current Account', href: 'REPLACE_WITH_PREMIER_CURRENT_ACCOUNT_URL' },
                                { label: 'Premier Banking Benefits', href: 'REPLACE_WITH_PREMIER_BENEFITS_URL' },
                                { label: 'Wealth Management', href: 'REPLACE_WITH_WEALTH_MANAGEMENT_URL' },
                                { label: 'International Services', href: 'REPLACE_WITH_INTERNATIONAL_SERVICES_URL' },
                                { label: 'Premium Credit Cards', href: 'REPLACE_WITH_PREMIUM_CREDIT_CARDS_URL' },
                                { label: 'Exclusive Savings Rates', href: 'REPLACE_WITH_EXCLUSIVE_SAVINGS_URL' }
                            ]
                        },
                        {
                            title: 'Wealth Services',
                            links: [
                                { label: 'Investment Advice', href: 'REPLACE_WITH_INVESTMENT_ADVICE_URL' },
                                { label: 'Financial Planning', href: 'REPLACE_WITH_FINANCIAL_PLANNING_URL' },
                                { label: 'Retirement Planning', href: 'REPLACE_WITH_RETIREMENT_PLANNING_URL' },
                                { label: 'Tax Efficiency Services', href: 'REPLACE_WITH_TAX_EFFICIENCY_URL' }
                            ]
                        }
                    ]
                },
                'mortgages': {
                    title: 'Premier Mortgages',
                    sections: [
                        {
                            title: 'Exclusive Mortgages',
                            links: [
                                { label: 'Large Loan Mortgages', href: 'REPLACE_WITH_LARGE_LOAN_MORTGAGES_URL' },
                                { label: 'International Income Mortgages', href: 'REPLACE_WITH_INTERNATIONAL_INCOME_MORTGAGES_URL' },
                                { label: 'Portfolio Landlord Mortgages', href: 'REPLACE_WITH_PORTFOLIO_LANDLORD_URL' },
                                { label: 'Wealth-backed Lending', href: 'REPLACE_WITH_WEALTH_BACKED_LENDING_URL' }
                            ]
                        }
                    ]
                },
                'investment': {
                    title: 'Wealth Management',
                    sections: [
                        {
                            title: 'Investment Services',
                            links: [
                                { label: 'Portfolio Management', href: 'REPLACE_WITH_PORTFOLIO_MANAGEMENT_URL' },
                                { label: 'Discretionary Management', href: 'REPLACE_WITH_DISCRETIONARY_MANAGEMENT_URL' },
                                { label: 'Advisory Service', href: 'REPLACE_WITH_ADVISORY_SERVICE_URL' },
                                { label: 'Execution-only Service', href: 'REPLACE_WITH_EXECUTION_ONLY_URL' }
                            ]
                        },
                        {
                            title: 'Wealth Planning',
                            links: [
                                { label: 'Financial Planning', href: 'REPLACE_WITH_WEALTH_FINANCIAL_PLANNING_URL' },
                                { label: 'Retirement Planning', href: 'REPLACE_WITH_WEALTH_RETIREMENT_URL' },
                                { label: 'Inheritance Tax Planning', href: 'REPLACE_WITH_INHERITANCE_TAX_URL' },
                                { label: 'Education Fee Planning', href: 'REPLACE_WITH_EDUCATION_FEE_URL' }
                            ]
                        }
                    ]
                },
                'loans': {
                    title: 'Premier Loans',
                    sections: [
                        {
                            title: 'Exclusive Lending',
                            links: [
                                { label: 'Premier Personal Loans', href: 'REPLACE_WITH_PREMIER_PERSONAL_LOANS_URL' },
                                { label: 'Wealth-backed Lending', href: 'REPLACE_WITH_WEALTH_BACKED_LENDING_PREMIER_URL' },
                                { label: 'Large Loan Facilities', href: 'REPLACE_WITH_LARGE_LOAN_FACILITIES_URL' }
                            ]
                        }
                    ]
                },
                'credit-cards': {
                    title: 'Premium Credit Cards',
                    sections: [
                        {
                            title: 'Exclusive Cards',
                            links: [
                                { label: 'Premium Reward Cards', href: 'REPLACE_WITH_PREMIUM_REWARD_CARDS_URL' },
                                { label: 'Exclusive Benefits Cards', href: 'REPLACE_WITH_EXCLUSIVE_BENEFITS_CARDS_URL' },
                                { label: 'High Limit Cards', href: 'REPLACE_WITH_HIGH_LIMIT_CARDS_URL' }
                            ]
                        }
                    ]
                },
                'savings': {
                    title: 'Premier Savings',
                    sections: [
                        {
                            title: 'Exclusive Savings',
                            links: [
                                { label: 'Premium Savings Accounts', href: 'REPLACE_WITH_PREMIUM_SAVINGS_ACCOUNTS_URL' },
                                { label: 'Exclusive Interest Rates', href: 'REPLACE_WITH_EXCLUSIVE_INTEREST_RATES_URL' },
                                { label: 'Wealth Savings', href: 'REPLACE_WITH_WEALTH_SAVINGS_URL' }
                            ]
                        }
                    ]
                },
                'insurance': {
                    title: 'Premier Insurance',
                    sections: [
                        {
                            title: 'Exclusive Coverage',
                            links: [
                                { label: 'Premium Life Insurance', href: 'REPLACE_WITH_PREMIUM_LIFE_INSURANCE_URL' },
                                { label: 'Wealth Protection', href: 'REPLACE_WITH_WEALTH_PROTECTION_URL' },
                                { label: 'International Health', href: 'REPLACE_WITH_INTERNATIONAL_HEALTH_URL' }
                            ]
                        }
                    ]
                },
                'ways-to-bank': {
                    title: 'Premier Banking Access',
                    sections: [
                        {
                            title: 'Exclusive Services',
                            links: [
                                { label: 'Dedicated Relationship Manager', href: 'REPLACE_WITH_DEDICATED_MANAGER_URL' },
                                { label: 'Priority Banking Centers', href: 'REPLACE_WITH_PRIORITY_BANKING_CENTERS_URL' },
                                { label: '24/7 Premier Support', href: 'REPLACE_WITH_24_7_PREMIER_SUPPORT_URL' }
                            ]
                        }
                    ]
                },
                'help-and-support': {
                    title: 'Premier Support',
                    sections: [
                        {
                            title: 'Exclusive Assistance',
                            links: [
                                { label: 'Premier Concierge', href: 'REPLACE_WITH_PREMIER_CONCIERGE_URL' },
                                { label: 'Wealth Advisory', href: 'REPLACE_WITH_WEALTH_ADVISORY_URL' },
                                { label: 'International Banking Support', href: 'REPLACE_WITH_INTERNATIONAL_BANKING_SUPPORT_URL' }
                            ]
                        }
                    ]
                }
            },
            'business': {
                'accounts': {
                    title: 'Business Accounts',
                    sections: [
                        {
                            title: 'Business Banking',
                            links: [
                                { label: 'Business Current Account', href: 'REPLACE_WITH_BUSINESS_CURRENT_ACCOUNT_URL' },
                                { label: 'Startup Business Account', href: 'REPLACE_WITH_STARTUP_ACCOUNT_URL' },
                                { label: 'Charity Bank Account', href: 'REPLACE_WITH_CHARITY_ACCOUNT_URL' },
                                { label: 'Community Account', href: 'REPLACE_WITH_COMMUNITY_ACCOUNT_URL' },
                                { label: 'Business Reserve Account', href: 'REPLACE_WITH_BUSINESS_RESERVE_URL' }
                            ]
                        },
                        {
                            title: 'Business Services',
                            links: [
                                { label: 'Business Online Banking', href: 'REPLACE_WITH_BUSINESS_ONLINE_URL' },
                                { label: 'Business Mobile App', href: 'REPLACE_WITH_BUSINESS_APP_URL' },
                                { label: 'Business Debit Cards', href: 'REPLACE_WITH_BUSINESS_DEBIT_CARDS_URL' },
                                { label: 'Business Overdrafts', href: 'REPLACE_WITH_BUSINESS_OVERDRAFTS_URL' }
                            ]
                        }
                    ]
                },
                'mortgages': {
                    title: 'Commercial Mortgages',
                    sections: [
                        {
                            title: 'Business Property',
                            links: [
                                { label: 'Commercial Property Loans', href: 'REPLACE_WITH_COMMERCIAL_PROPERTY_LOANS_URL' },
                                { label: 'Buy-to-Let Mortgages', href: 'REPLACE_WITH_BUY_TO_LET_MORTGAGES_URL' },
                                { label: 'Development Finance', href: 'REPLACE_WITH_DEVELOPMENT_FINANCE_URL' }
                            ]
                        }
                    ]
                },
                'loans': {
                    title: 'Business Loans',
                    sections: [
                        {
                            title: 'Business Finance',
                            links: [
                                { label: 'Business Loans', href: 'REPLACE_WITH_BUSINESS_LOANS_URL' },
                                { label: 'Commercial Mortgages', href: 'REPLACE_WITH_COMMERCIAL_MORTGAGES_URL' },
                                { label: 'Asset Finance', href: 'REPLACE_WITH_ASSET_FINANCE_URL' },
                                { label: 'Invoice Finance', href: 'REPLACE_WITH_INVOICE_FINANCE_URL' },
                                { label: 'Startup Loans', href: 'REPLACE_WITH_STARTUP_LOANS_URL' },
                                { label: 'Growth Finance', href: 'REPLACE_WITH_GROWTH_FINANCE_URL' }
                            ]
                        }
                    ]
                },
                'credit-cards': {
                    title: 'Business Credit Cards',
                    sections: [
                        {
                            title: 'Corporate Cards',
                            links: [
                                { label: 'Business Credit Cards', href: 'REPLACE_WITH_BUSINESS_CREDIT_CARDS_URL' },
                                { label: 'Corporate Cards', href: 'REPLACE_WITH_CORPORATE_CARDS_URL' },
                                { label: 'Expense Management', href: 'REPLACE_WITH_EXPENSE_MANAGEMENT_URL' }
                            ]
                        }
                    ]
                },
                'savings': {
                    title: 'Business Savings',
                    sections: [
                        {
                            title: 'Corporate Savings',
                            links: [
                                { label: 'Business Savings Accounts', href: 'REPLACE_WITH_BUSINESS_SAVINGS_ACCOUNTS_URL' },
                                { label: 'Corporate Bonds', href: 'REPLACE_WITH_CORPORATE_BONDS_URL' },
                                { label: 'Treasury Services', href: 'REPLACE_WITH_TREASURY_SERVICES_URL' }
                            ]
                        }
                    ]
                },
                'investment': {
                    title: 'Business Investment',
                    sections: [
                        {
                            title: 'Corporate Investment',
                            links: [
                                { label: 'Business Investment Accounts', href: 'REPLACE_WITH_BUSINESS_INVESTMENT_ACCOUNTS_URL' },
                                { label: 'Corporate Wealth Management', href: 'REPLACE_WITH_CORPORATE_WEALTH_MANAGEMENT_URL' },
                                { label: 'Pension Schemes', href: 'REPLACE_WITH_PENSION_SCHEMES_URL' }
                            ]
                        }
                    ]
                },
                'insurance': {
                    title: 'Business Insurance',
                    sections: [
                        {
                            title: 'Commercial Insurance',
                            links: [
                                { label: 'Business Liability Insurance', href: 'REPLACE_WITH_BUSINESS_LIABILITY_INSURANCE_URL' },
                                { label: 'Professional Indemnity', href: 'REPLACE_WITH_PROFESSIONAL_INDEMNITY_URL' },
                                { label: 'Commercial Property Insurance', href: 'REPLACE_WITH_COMMERCIAL_PROPERTY_INSURANCE_URL' }
                            ]
                        }
                    ]
                },
                'ways-to-bank': {
                    title: 'Business Banking Access',
                    sections: [
                        {
                            title: 'Corporate Services',
                            links: [
                                { label: 'Business Online Banking', href: 'REPLACE_WITH_BUSINESS_ONLINE_BANKING_URL' },
                                { label: 'Corporate Mobile App', href: 'REPLACE_WITH_CORPORATE_MOBILE_APP_URL' },
                                { label: 'Trade Services', href: 'REPLACE_WITH_TRADE_SERVICES_URL' }
                            ]
                        }
                    ]
                },
                'help-and-support': {
                    title: 'Business Support',
                    sections: [
                        {
                            title: 'Business Help',
                            links: [
                                { label: 'Business Banking FAQs', href: 'REPLACE_WITH_BUSINESS_FAQS_URL' },
                                { label: 'Business Fraud Protection', href: 'REPLACE_WITH_BUSINESS_FRAUD_URL' },
                                { label: 'Business Account Management', href: 'REPLACE_WITH_BUSINESS_ACCOUNT_MANAGEMENT_URL' },
                                { label: 'Business Support Services', href: 'REPLACE_WITH_BUSINESS_SUPPORT_URL' }
                            ]
                        }
                    ]
                }
            },
            'wealth': {
                'investment': {
                    title: 'Wealth Management',
                    sections: [
                        {
                            title: 'Investment Services',
                            links: [
                                { label: 'Portfolio Management', href: 'REPLACE_WITH_WEALTH_PORTFOLIO_MANAGEMENT_URL' },
                                { label: 'Discretionary Management', href: 'REPLACE_WITH_WEALTH_DISCRETIONARY_URL' },
                                { label: 'Advisory Service', href: 'REPLACE_WITH_WEALTH_ADVISORY_URL' },
                                { label: 'Execution-only Service', href: 'REPLACE_WITH_WEALTH_EXECUTION_URL' }
                            ]
                        },
                        {
                            title: 'Wealth Planning',
                            links: [
                                { label: 'Financial Planning', href: 'REPLACE_WITH_WEALTH_FINANCIAL_PLANNING_URL' },
                                { label: 'Retirement Planning', href: 'REPLACE_WITH_WEALTH_RETIREMENT_PLANNING_URL' },
                                { label: 'Inheritance Tax Planning', href: 'REPLACE_WITH_WEALTH_INHERITANCE_TAX_URL' },
                                { label: 'Education Fee Planning', href: 'REPLACE_WITH_WEALTH_EDUCATION_FEE_URL' }
                            ]
                        }
                    ]
                },
                'accounts': {
                    title: 'Wealth Accounts',
                    sections: [
                        {
                            title: 'Premium Accounts',
                            links: [
                                { label: 'Wealth Management Accounts', href: 'REPLACE_WITH_WEALTH_MANAGEMENT_ACCOUNTS_URL' },
                                { label: 'Private Banking Accounts', href: 'REPLACE_WITH_PRIVATE_BANKING_ACCOUNTS_URL' },
                                { label: 'International Wealth Accounts', href: 'REPLACE_WITH_INTERNATIONAL_WEALTH_ACCOUNTS_URL' }
                            ]
                        }
                    ]
                },
                'mortgages': {
                    title: 'Wealth Mortgages',
                    sections: [
                        {
                            title: 'High Net Worth Lending',
                            links: [
                                { label: 'Luxury Property Finance', href: 'REPLACE_WITH_LUXURY_PROPERTY_FINANCE_URL' },
                                { label: 'International Mortgages', href: 'REPLACE_WITH_INTERNATIONAL_MORTGAGES_URL' },
                                { label: 'Wealth-backed Lending', href: 'REPLACE_WITH_WEALTH_BACKED_LENDING_WEALTH_URL' }
                            ]
                        }
                    ]
                }
            },
            'corporate': {
                'accounts': {
                    title: 'Corporate Banking',
                    sections: [
                        {
                            title: 'Corporate Accounts',
                            links: [
                                { label: 'Corporate Current Accounts', href: 'REPLACE_WITH_CORPORATE_CURRENT_ACCOUNTS_URL' },
                                { label: 'Treasury Services', href: 'REPLACE_WITH_TREASURY_SERVICES_URL' },
                                { label: 'Cash Management', href: 'REPLACE_WITH_CASH_MANAGEMENT_URL' },
                                { label: 'International Banking', href: 'REPLACE_WITH_CORPORATE_INTERNATIONAL_URL' }
                            ]
                        }
                    ]
                },
                'loans': {
                    title: 'Corporate Finance',
                    sections: [
                        {
                            title: 'Corporate Lending',
                            links: [
                                { label: 'Corporate Loans', href: 'REPLACE_WITH_CORPORATE_LOANS_URL' },
                                { label: 'Syndicated Lending', href: 'REPLACE_WITH_SYNDICATED_LENDING_URL' },
                                { label: 'Project Finance', href: 'REPLACE_WITH_PROJECT_FINANCE_URL' }
                            ]
                        }
                    ]
                },
                'investment': {
                    title: 'Corporate Investment',
                    sections: [
                        {
                            title: 'Institutional Services',
                            links: [
                                { label: 'Capital Markets', href: 'REPLACE_WITH_CAPITAL_MARKETS_URL' },
                                { label: 'M&A Advisory', href: 'REPLACE_WITH_M_A_ADVISORY_URL' },
                                { label: 'Corporate Finance', href: 'REPLACE_WITH_CORPORATE_FINANCE_URL' }
                            ]
                        }
                    ]
                }
            },
            'private': {
                'investment': {
                    title: 'Private Banking',
                    sections: [
                        {
                            title: 'Private Client Services',
                            links: [
                                { label: 'Private Banking', href: 'REPLACE_WITH_PRIVATE_BANKING_URL' },
                                { label: 'Family Office Services', href: 'REPLACE_WITH_FAMILY_OFFICE_URL' },
                                { label: 'Trust Services', href: 'REPLACE_WITH_TRUST_SERVICES_URL' },
                                { label: 'Art & Luxury Asset Finance', href: 'REPLACE_WITH_ART_FINANCE_URL' }
                            ]
                        }
                    ]
                },
                'accounts': {
                    title: 'Private Accounts',
                    sections: [
                        {
                            title: 'Exclusive Banking',
                            links: [
                                { label: 'Private Current Accounts', href: 'REPLACE_WITH_PRIVATE_CURRENT_ACCOUNTS_URL' },
                                { label: 'Offshore Banking', href: 'REPLACE_WITH_OFFSHORE_BANKING_PRIVATE_URL' },
                                { label: 'Multi-currency Accounts', href: 'REPLACE_WITH_MULTI_CURRENCY_ACCOUNTS_URL' }
                            ]
                        }
                    ]
                }
            },
            'international': {
                'accounts': {
                    title: 'International Banking',
                    sections: [
                        {
                            title: 'Global Services',
                            links: [
                                { label: 'Offshore Banking', href: 'REPLACE_WITH_OFFSHORE_BANKING_URL' },
                                { label: 'International Accounts', href: 'REPLACE_WITH_INTERNATIONAL_ACCOUNTS_URL' },
                                { label: 'Currency Services', href: 'REPLACE_WITH_CURRENCY_SERVICES_URL' },
                                { label: 'Expatriate Banking', href: 'REPLACE_WITH_EXPATRIATE_BANKING_URL' }
                            ]
                        }
                    ]
                },
                'investment': {
                    title: 'International Investment',
                    sections: [
                        {
                            title: 'Global Markets',
                            links: [
                                { label: 'International Trading', href: 'REPLACE_WITH_INTERNATIONAL_TRADING_INTL_URL' },
                                { label: 'Foreign Exchange', href: 'REPLACE_WITH_FOREIGN_EXCHANGE_URL' },
                                { label: 'Cross-border Investment', href: 'REPLACE_WITH_CROSS_BORDER_INVESTMENT_URL' }
                            ]
                        }
                    ]
                },
                'loans': {
                    title: 'International Lending',
                    sections: [
                        {
                            title: 'Global Finance',
                            links: [
                                { label: 'International Mortgages', href: 'REPLACE_WITH_INTERNATIONAL_MORTGAGES_INTL_URL' },
                                { label: 'Cross-border Loans', href: 'REPLACE_WITH_CROSS_BORDER_LOANS_URL' },
                                { label: 'Foreign Currency Loans', href: 'REPLACE_WITH_FOREIGN_CURRENCY_LOANS_URL' }
                            ]
                        }
                    ]
                }
            }
        };

        // Default menu structure for banking types that don't have specific menus
        const defaultMenuData = {
            'accounts': { title: 'Accounts', sections: [] },
            'mortgages': { title: 'Mortgages', sections: [] },
            'loans': { title: 'Loans', sections: [] },
            'credit-cards': { title: 'Credit Cards', sections: [] },
            'savings': { title: 'Savings', sections: [] },
            'investment': { title: 'Investments', sections: [] },
            'insurance': { title: 'Insurance', sections: [] },
            'ways-to-bank': { title: 'Ways to Bank', sections: [] },
            'help-and-support': { title: 'Help & Support', sections: [] }
        };

        // Function to get menu data for current banking type
        function getCurrentMenuData(bankingType) {
            return menuData[bankingType] || menuData['personal']; // Fallback to personal if not found
        }

        // Function to generate mobile navigation
        function generateMobileNav(bankingType = 'personal') {
            const currentMenuData = getCurrentMenuData(bankingType);
            let html = '';
            
            for (const [key, menu] of Object.entries(currentMenuData)) {
                if (menu.sections && menu.sections.length > 0) {
                    html += `<a href="#" class="mobile-nav-link" data-menu="${key}">${menu.title}</a>`;
                }
            }
            
            // Add default menus if they're missing from the current banking type
            for (const [key, menu] of Object.entries(defaultMenuData)) {
                if (!currentMenuData[key]) {
                    html += `<a href="#" class="mobile-nav-link" data-menu="${key}">${menu.title}</a>`;
                }
            }
            
            mobileNavLinks.innerHTML = html;
            
            // Add event listeners to mobile nav links
            document.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const menuKey = e.target.getAttribute('data-menu');
                    showMobileSubMenu(menuKey, bankingType);
                });
            });
        }

        // Function to show mobile sub-menu
        function showMobileSubMenu(menuKey, bankingType = 'personal') {
            const currentMenuData = getCurrentMenuData(bankingType);
            const menu = currentMenuData[menuKey] || defaultMenuData[menuKey];
            
            if (!menu || !menu.sections || menu.sections.length === 0) {
                // Show empty state or fallback
                let html = `
                    <button class="back-button" onclick="showMainLevel()">
                        ‹ Back
                    </button>
                    <div class="sub-level-title">${menu?.title || 'Menu'}</div>
                    <p>Content coming soon for this section.</p>
                `;
                showSubLevel(html);
                return;
            }

            let html = `
                <button class="back-button" onclick="showMainLevel()">
                    ‹ Back
                </button>
                <div class="sub-level-title">${menu.title}</div>
            `;
            
            menu.sections.forEach(section => {
                html += `
                    <div class="sub-section">
                        <h6>${section.title}</h6>
                        <div class="sub-links">
                `;
                section.links.forEach(link => {
                    // Now all links are objects with label and href
                    const label = link.label || '';
                    const href = link.href || '#';
                    html += `<a href="${href}">${label}</a>`;
                });
                html += `
                        </div>
                    </div>
                `;
            });

            showSubLevel(html);
        }

        // Function to generate desktop dropdown HTML
        function generateDesktopDropdownHTML(menuKey, bankingType = 'personal') {
            const currentMenuData = getCurrentMenuData(bankingType);
            const menu = currentMenuData[menuKey] || defaultMenuData[menuKey];
            
            if (!menu || !menu.sections || menu.sections.length === 0) {
                return '<div class="p-4 text-center">Content coming soon</div>';
            }

            let html = `<div class="row g-0" style="width: 100%; justify-content: space-around; padding: 20px;">`;
            
            menu.sections.forEach(section => {
                html += `<div class="col-3 p-3">`;
                html += `<h5>${section.title}</h5>`;
                section.links.forEach(link => {
                    // Now all links are objects with label and href
                    const label = link.label || '';
                    const href = link.href || '#';
                    html += `<a href="${href}" class="d-block mb-2">${label}</a>`;
                });
                html += `</div>`;
            });
            
            html += `</div>`;
            return html;
        }

        // Update the loadMainContent function to pass banking type
        function loadMainContent(file, bankingType = 'personal') {
            console.log("Loading content:", file, "for banking type:", bankingType);
            
            fetch(`content/${file}.html`)
                .then(res => {
                    if (!res.ok) throw new Error("File not found");
                    return res.text();
                })
                .then(html => {
                    console.log("Content loaded successfully");
                    contentDisplay.innerHTML = html;
                    
                    // Re-initialize AOS after content loads
                    setTimeout(() => {
                        if (typeof AOS !== 'undefined') {
                            AOS.init({
                                duration: 800,
                                once: false,
                                mirror: true,
                                offset: 50,
                                easing: 'ease-out',
                                delay: 50,
                                disable: window.innerWidth < 768 ? false : false,
                                startEvent: 'DOMContentLoaded',
                                throttleDelay: 99,
                                mobile: true
                            });
                            AOS.refresh();
                        }
                    }, 150);

                    // CRITICAL: Re-initialize desktop dropdown listeners for the new content
                    setTimeout(() => {
                        updateDesktopDropdownListeners(bankingType);
                        generateMobileNav(bankingType);
                    }, 100);
                    
                })
                .catch(err => {
                    console.error("Error loading content:", err);
                    // Create a functional fallback that includes navigation
                    contentDisplay.innerHTML = `
                        <div class="container mt-5">
                            <div class="row">
                                <div class="col-12">
                                    <h1>${bankingType.charAt(0).toUpperCase() + bankingType.slice(1)} Banking</h1>
                                    <div class="alert alert-info">
                                        <strong>Note:</strong> The ${bankingType} content page is being prepared.
                                        Currently viewing fallback content with working navigation.
                                    </div>
                                    
                                    <!-- Add navigation structure so dropdowns work -->
                                    <div class="text-light w-70 ps-lg-5 ps-0 fw-bold border-bottom border-1 border-gray-100 pb-3 position-relative">
                                        <div class="bottomtestss d-flex fl gap-5 w-20" style="padding-left: 200px; flex-wrap: wrap;">
                                            <a href="#" class="text-dark nav-link" data-menu="accounts">accounts</a>
                                            <a href="#" class="text-dark nav-link" data-menu="mortgages">mortgages</a>
                                            <a href="#" class="text-dark nav-link" data-menu="loans">loans</a>
                                            <a href="#" class="text-dark nav-link" data-menu="credit-cards">credit cards</a>
                                            <a href="#" class="text-dark nav-link" data-menu="savings">savings</a>
                                            <a href="#" class="text-dark nav-link" data-menu="investment">investment</a>
                                            <a href="#" class="text-dark nav-link" data-menu="insurance">insurance</a>
                                            <a href="#" class="text-dark nav-link" data-menu="ways-to-bank">ways to bank</a>
                                            <a href="#" class="text-dark nav-link" data-menu="help-and-support">help & support</a>
                                        </div>
                                        <div id="dynamicDropdown" class="dynamic-dropdown text-dark"></div>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <p>This is temporary content for ${bankingType} banking. The navigation menus above should work correctly.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    // Initialize navigation for the fallback content
                    setTimeout(() => {
                        updateDesktopDropdownListeners(bankingType);
                        generateMobileNav(bankingType);
                    }, 100);
                });
        }

        // Desktop dropdown: delegated listener initialized once so dynamically injected
        // .nav-link elements work without needing to re-bind listeners.
        let desktopDropdownDelegationInitialized = false;
        let currentBankingType = 'personal';
        let currentMenu = null;

        function updateDesktopDropdownListeners(bankingType = 'personal') {
            // Keep the latest banking type for use by the delegated handler
            currentBankingType = bankingType;

            // Ensure dynamicDropdown reference is available when needed (may be inside injected content)
            const dynamicDropdown = document.getElementById('dynamicDropdown');

            // Initialize delegation once
            if (!desktopDropdownDelegationInitialized) {
                document.addEventListener('click', function(e) {
                    const navLink = e.target.closest('.nav-link');
                    const dynamicDropdownEl = document.getElementById('dynamicDropdown');

                    // If a .nav-link was clicked, toggle its menu
                    if (navLink) {
                        e.preventDefault();
                        const menuKey = navLink.getAttribute('data-menu');

                        if (!dynamicDropdownEl) return; // nothing to show into

                        if (currentMenu === menuKey) {
                            dynamicDropdownEl.classList.remove('active');
                            currentMenu = null;
                        } else {
                            const html = generateDesktopDropdownHTML(menuKey, currentBankingType);
                            dynamicDropdownEl.innerHTML = html;
                            dynamicDropdownEl.classList.add('active');
                            currentMenu = menuKey;
                        }

                        return;
                    }

                    // If click is outside nav links and outside the dropdown, hide it
                    if (!e.target.closest('.nav-link') && !e.target.closest('#dynamicDropdown')) {
                        if (dynamicDropdownEl) dynamicDropdownEl.classList.remove('active');
                        currentMenu = null;
                    }
                });

                desktopDropdownDelegationInitialized = true;
            }

            // Also update the contents if a menu is already open and bankingType changed
            if (currentMenu) {
                const dynamicDropdownEl = document.getElementById('dynamicDropdown');
                if (dynamicDropdownEl) {
                    dynamicDropdownEl.innerHTML = generateDesktopDropdownHTML(currentMenu, currentBankingType);
                }
            }
        }

        // --- Dropdown logic ---
        const dropdownButton = document.querySelector(".dropdown");
        const dropdown = document.querySelector(".options-h");
        const greaterthansign = document.querySelector(".greaterthan");
        const selectedText = document.getElementById("dropdown-selected");
        const options = document.querySelectorAll(".options-h a");

        // Toggle dropdown (guarded)
        if (dropdownButton && dropdown && greaterthansign) {
            dropdownButton.addEventListener("click", () => {
                dropdown.classList.toggle("showdashlist");
                greaterthansign.classList.toggle("turnsign");
            });

            // Close dropdown if clicked outside
            document.addEventListener("click", (e) => {
                if (!dropdownButton.contains(e.target)) {
                    dropdown.classList.remove("showdashlist");
                    greaterthansign.classList.remove("turnsign");
                }
            });
        }

        // Update dropdown option clicks to pass banking type (guarded)
        if (options && options.length > 0 && selectedText) {
            options.forEach(option => {
                option.addEventListener("click", e => {
                    const target = option.getAttribute("data-target");
                    if (target === "samepage") {
                        e.preventDefault();
                        const value = option.getAttribute("data-value");
                        selectedText.textContent = option.textContent;
                        loadMainContent(value, value); // Pass banking type
                        if (dropdown) dropdown.classList.remove("showdashlist");
                    }
                });
            });
        }

        // Update default load to pass banking type
        window.addEventListener("load", () => {
            selectedText.textContent = "Personal";
            loadMainContent("personal", "personal");
        });
    </script>
</body>
</html>