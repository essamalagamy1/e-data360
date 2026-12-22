<?php

/*
 * Search engine text (titles and descriptions Google shows) + the service and sector pages.
 * House rules: no prices, no speed promises, no chatbot talk; meetings are online.
 */
return [
    'pages' => [
        'home' => [
            't' => 'Power BI & Excel Dashboard Design and Data Analysis | E-Data 360',
            'd' => 'We turn scattered data into clear decision dashboards in Power BI and Excel, with data cleaning and report presentations. 300+ clients and 480+ projects across Saudi Arabia and the Gulf.',
        ],
        'services' => [
            't' => 'Services: Power BI & Excel Dashboards, Presentations, Data Analysis | E-Data 360',
            'd' => 'Power BI and Excel dashboard design, monthly performance tracking, data-driven PowerPoint decks, websites and systems, and a hands-on Power BI course. We start with an online meeting about your data.',
        ],
        'portfolio' => [
            't' => 'Our Work: Interactive Power BI & Excel Dashboard Samples | E-Data 360',
            'd' => 'Dashboard samples we built for healthcare, education, HR, sales and project management. Every sample uses demo data and is interactive.',
        ],
        'about' => [
            't' => 'About Us | The E-Data 360 Data Analysis & Dashboard Team',
            'd' => 'A team focused on data analysis, dashboard design and presentations. We have worked with 300+ clients across government, healthcare, education and business.',
        ],
        'contact' => [
            't' => 'Contact Us | E-Data 360',
            'd' => 'Reach the E-Data 360 team on WhatsApp or email, or request your dashboard and we will set up an online meeting to understand your data.',
        ],
        'request-design.create' => [
            't' => 'Request a Power BI or Excel Dashboard | E-Data 360',
            'd' => 'Tell us about your data and what the dashboard should answer. We will get in touch and set up an online meeting before we start.',
        ],
        'testimonials.index' => [
            't' => 'Client Reviews | E-Data 360',
            'd' => 'Reviews from E-Data 360 clients in healthcare, education, government and business about the dashboards and presentations we built for them.',
        ],
        'testimonial.create' => [
            't' => 'Share Your Experience | E-Data 360',
            'd' => 'Worked with us? Tell us how it went and what you received; your review helps others choose.',
        ],
        'articles' => [
            't' => 'Articles on Data Analysis, Power BI and Excel | E-Data 360',
            'd' => 'Practical articles on dashboard design, KPIs, data cleaning, and when to use Excel or Power BI.',
        ],
        'careers.create' => [
            't' => 'Careers | Join the E-Data 360 Team',
            'd' => 'Love data analysis, dashboards and presentations? Send us your details and experience to join E-Data 360.',
        ],
        'privacy' => [
            't' => 'Privacy Policy | E-Data 360',
            'd' => 'How E-Data 360 handles your data and your project data: used for your project only, with an NDA on request.',
        ],
        'terms' => [
            't' => 'Terms and Conditions | E-Data 360',
            'd' => 'Terms and conditions for E-Data 360 dashboard design, data analysis and presentation services.',
        ],
    ],

    'project_suffix' => 'E-Data 360 sample work',
    'article_suffix' => 'E-Data 360 articles',

    'ui' => [
        'home' => 'Home',
        'services' => 'Services',
        'sectors' => 'Sectors',
        'for' => 'Who is it for?',
        'get' => 'What you get',
        'how' => 'How we work',
        'faq' => 'Frequently asked questions',
        'work' => 'Samples of our work',
        'all_work' => 'All our work',
        'boards' => 'Dashboards we build for this sector',
        'voices' => 'What clients in this sector say',
        'other_services' => 'Other services',
        'other_sectors' => 'Other sectors',
        'details' => 'Service details',
        'order' => 'Request this service',
        'ask' => 'Ask us on WhatsApp',
        'demo_note' => 'Samples use our own demo data, to protect our clients’ data.',
        'by_sector' => 'By sector',
        'by_service' => 'By service',
    ],

    'services' => [
        'power-bi-dashboards' => [
            'name' => 'Power BI dashboards',
            't' => 'Professional Power BI Dashboard Design | E-Data 360',
            'd' => 'Interactive Power BI dashboards connected to your data sources (Excel, SQL, SharePoint) with automatic refresh, data cleaning, and a walkthrough for your team.',
            'h1' => 'Power BI dashboard design',
            'lead' => 'One dashboard that brings your numbers together from every source, refreshes itself, and filters with a click.',
            'body' => [
                'Most organisations have plenty of data, but it is scattered: an Excel file in each department, a monthly report put together by hand, and numbers that differ from file to file. A Power BI dashboard brings it all into one place so a manager sees the whole picture and can drill into the details.',
                'We start from the decision the dashboard should support, then clean the data, build a tidy data model with correct DAX measures, and design the pages in your brand. The result reads clearly the first time someone opens it.',
            ],
            'for' => [
                'A manager who wants department or company performance on one screen',
                'A team that compiles reports by hand from several files every month',
                'An organisation with data in Excel or internal systems that needs one report',
            ],
            'get' => [
                'Data cleaning and consolidation before any design',
                'A tidy data model and DAX measures for your KPIs',
                'Branded pages with filters and page navigation',
                'Connection to your sources with scheduled refresh',
                'A PBIX file you fully own, plus a walkthrough for your team',
            ],
            'faq' => [
                ['q' => 'Do we need a Power BI Pro licence?', 'a' => 'Not to start. We deliver a PBIX file that runs in the free Power BI Desktop, and if you want to publish it for your team online we explain the options that fit you.'],
                ['q' => 'Our data is messy. Can we still start?', 'a' => 'Most projects start that way. Cleaning and consolidating data is part of our work before we design any chart.'],
                ['q' => 'How do you keep our data confidential?', 'a' => 'We use your data for your project only, sign an NDA on request, and never share it with anyone.'],
                ['q' => 'What happens after delivery?', 'a' => 'We hand over in an online meeting where we walk through the dashboard, followed by a revision period. Any later development is agreed with you.'],
            ],
        ],
        'excel-dashboards' => [
            'name' => 'Excel dashboards',
            't' => 'Interactive Excel Dashboard Design | E-Data 360',
            'd' => 'Excel dashboards inside your own workbook: tidy tables and formulas, slicers and buttons, and charts that update themselves, on any computer with Excel.',
            'h1' => 'Excel dashboard design',
            'lead' => 'A dashboard inside your own file: add your data, press refresh, and watch everything update.',
            'body' => [
                'Excel is the tool your team already knows. Instead of moving to new software, we build a dashboard inside the same workbook: a clean input table, formulas or Power Query to calculate the KPIs, and a dashboard sheet with slicers, buttons and clear charts.',
                'An Excel dashboard suits teams that pass files around by email or WhatsApp, or organisations without Power BI. If your data grows later, we can move it to Power BI with the same idea.',
            ],
            'for' => [
                'A team that works in Excel and does not want new software',
                'Regular tracking of tasks, staff, sales or stock',
                'Recurring files that take hours to compile every month',
            ],
            'get' => [
                'Data organised in clear input tables',
                'Formulas or Power Query that calculate the KPIs',
                'A dashboard sheet with slicers, buttons and charts',
                'One-click update with Refresh All',
                'A walkthrough of the file for your team',
            ],
            'faq' => [
                ['q' => 'When should I pick Excel over Power BI?', 'a' => 'When your data is moderate in size, your team shares the file, and you have no Power BI licence. If you need several sources and automatic refresh, Power BI fits better.'],
                ['q' => 'Can I add new data myself?', 'a' => 'Yes. You add rows to the data table, press Refresh All, and the dashboard updates.'],
                ['q' => 'Does it work on every Excel version?', 'a' => 'It works on current Excel versions; we check yours before we start so we choose the right approach.'],
            ],
        ],
        'performance-tracking' => [
            'name' => 'Monthly performance tracking',
            't' => 'Monthly Business Performance & KPI Tracking | E-Data 360',
            'd' => 'A monthly package where we track your company KPIs: we gather the data, refresh the dashboards, and send you a report with notes. Built for small and mid-sized businesses.',
            'h1' => 'Monthly business performance tracking',
            'lead' => 'We act as your data team: we follow your KPIs every month and flag what needs attention early.',
            'body' => [
                'Many small and mid-sized companies have no dedicated data analyst, so reports arrive late or not at all. In this package we agree with you on the KPIs that matter, build a dashboard for them, refresh it every month, and send you a summary with notes.',
                'You always know where you stand: sales, costs, team performance or any measure you care about, without chasing the numbers yourself.',
            ],
            'for' => [
                'A small or mid-sized company without a data analyst',
                'A business owner who wants a clear monthly report',
                'A department that needs ongoing tracking, not a one-off dashboard',
            ],
            'get' => [
                'Agreed KPIs that matter to your business',
                'A tracking dashboard built on your data',
                'Regular data and dashboard refresh',
                'A monthly report with notes and recommendations',
                'A regular online meeting to review the numbers',
            ],
            'faq' => [
                ['q' => 'How is this different from a one-off dashboard?', 'a' => 'With a dashboard you receive a file and run it yourself. With monthly tracking we refresh the data, read the numbers and send you notes every month.'],
                ['q' => 'What data do you need?', 'a' => 'Whatever you have: Excel files, exports from your accounting or sales system, or simple tables. We organise them.'],
            ],
        ],
        'websites-and-systems' => [
            'name' => 'Websites and systems',
            't' => 'Website Design, Web Platforms and Custom Systems | E-Data 360',
            'd' => 'Company websites and internal systems built around how you work: staff, tasks, sales and customer management, with a dashboard for your team.',
            'h1' => 'Custom websites and systems',
            'lead' => 'Websites and software built around the way you work, not a template you have to adapt to.',
            'body' => [
                'As your business grows, scattered files stop being enough. We build an internal system that keeps staff, tasks, sales or customer data in one place, with permissions for each person and a dashboard of the numbers that matter.',
                'We also design company websites that present your services and work professionally on phones and computers.',
                'And we build full platforms: learning platforms for schools and instructors, restaurant subscriptions, classifieds, and WhatsApp automation on our own product, Tawhub. Samples are below.',
            ],
            'for' => [
                'A company running on scattered files that wants one system',
                'A business that needs a website for its services and work',
                'A department that needs a system with per-user permissions',
                'Anyone with an idea for a platform or web app',
            ],
            'get' => [
                'A review of how you work before design',
                'A system or website that works on phone and desktop',
                'A dashboard of your key numbers',
                'User permissions',
                'Training for your team and support after delivery',
            ],
            'faq' => [
                ['q' => 'Can the system feed a Power BI dashboard?', 'a' => 'Yes, the data saved in the system can be shown in Power BI or inside the system itself.'],
                ['q' => 'Who owns the system after delivery?', 'a' => 'You do. We agree on hosting and handover at the start of the project.'],
            ],
        ],
        'whatsapp-automation' => [
            'name' => 'WhatsApp automation',
            't' => 'WhatsApp Automation and API Integration for Business | E-Data 360',
            'd' => 'WhatsApp automation for companies and stores on our own platform, Tawhub: bulk and scheduled messages, auto replies, templates and API integration.',
            'h1' => 'WhatsApp automation for business',
            'lead' => 'Customer messages and order alerts run by themselves on WhatsApp, from our platform Tawhub.',
            'body' => [
                'Most of your customers are on WhatsApp, and answering every message by hand takes your team’s time. Our platform Tawhub puts it all in one panel: campaigns to your customer lists, scheduled messages and automatic replies to common questions.',
                'If you run a store or an internal system, we connect it to WhatsApp through an API: order confirmations, shipping updates, appointment reminders or alerts for your team. We learn how you work first, then set up the connection and templates with you.',
            ],
            'for' => [
                'An online store that wants order confirmations and updates on WhatsApp',
                'A clinic or service centre that needs appointment reminders',
                'A company that wants WhatsApp alerts from its internal system',
            ],
            'get' => [
                'Your account set up on Tawhub',
                'Message templates and auto replies that fit your business',
                'Scheduled messages and campaigns to your customer lists',
                'API integration with your website, store or system',
                'Training for your team',
            ],
            'faq' => [
                ['q' => 'How is Tawhub related to E-Data 360?', 'a' => 'Tawhub is one of our products. We set it up for you and connect it to your systems.'],
                ['q' => 'Can it connect to my store or system?', 'a' => 'Yes. There is a REST API and a WordPress and WooCommerce plugin. We review your system with you before connecting it.'],
                ['q' => 'Can I message any number?', 'a' => 'We advise messaging customers who agreed to hear from you and following WhatsApp’s policies, to keep your number safe.'],
            ],
        ],
        'powerpoint-presentations' => [
            'name' => 'PowerPoint presentations',
            't' => 'Professional PowerPoint Presentation and Report Design | E-Data 360',
            'd' => 'We turn your numbers and reports into clear, branded PowerPoint decks: readable charts and a story your audience follows in the meeting.',
            'h1' => 'Professional PowerPoint design',
            'lead' => 'We turn your numbers into a story your audience follows, from the first slide to the last.',
            'body' => [
                'A great report can get lost in a crowded deck. We put your points in a clear order, turn tables into readable charts, and design the slides in your brand, whether for a management meeting, an annual report or a KPI review.',
                'We also build interactive decks you can navigate with a click, ideal for large reports presented more than once.',
            ],
            'for' => [
                'Annual or quarterly reports for senior management',
                'KPI reviews or project results',
                'An organisation that wants one branded deck template',
            ],
            'get' => [
                'Content arranged into a clear story',
                'Charts built from your numbers',
                'Design in your brand colours',
                'An editable PowerPoint file',
                'Interactive decks when needed',
            ],
            'faq' => [
                ['q' => 'Can I edit the deck after delivery?', 'a' => 'Yes, you get a fully editable PowerPoint file, and the charts are built so you can change their numbers.'],
                ['q' => 'Do you write the content?', 'a' => 'You send the numbers and key points; we arrange and word them concisely and review them with you.'],
            ],
        ],
        'power-bi-course' => [
            'name' => 'Power BI course',
            't' => 'Hands-on Power BI Course from Scratch | E-Data 360',
            'd' => 'A practical Power BI course: clean your data and build a professional dashboard step by step on real files, with a certificate of completion.',
            'h1' => 'The hands-on Power BI course',
            'lead' => 'Learn to build your own dashboard step by step, on real files, 100% practical.',
            'body' => [
                'The course follows our real dashboard work: you start by importing and cleaning data in Power Query, then build the data model and DAX measures, and finish by designing and publishing a complete dashboard.',
                'Every lesson comes with a practice file, and by the end you have a complete dashboard of your own to show at work.',
            ],
            'for' => [
                'Someone who prepares reports in Excel and wants to move to Power BI',
                'A junior data analyst who wants to build professional dashboards',
                'A team that wants to build its own dashboards',
            ],
            'get' => [
                'From scratch to advanced, in a clear order',
                'Power Query for data cleaning',
                'The data model and DAX',
                'Real practice files',
                'A certificate of completion',
            ],
            'faq' => [
                ['q' => 'Do I need prior experience?', 'a' => 'No, basic Excel is enough. The course starts from zero.'],
                ['q' => 'What software do I need?', 'a' => 'Power BI Desktop, which is free on Windows.'],
            ],
        ],
    ],

    'sectors' => [
        'healthcare' => [
            'name' => 'Healthcare',
            't' => 'Hospital & Healthcare Dashboards in Power BI and Excel | E-Data 360',
            'd' => 'Power BI and Excel dashboards for hospitals and health centres: patient experience, doctor rosters, health inspections, appointments and pharmacies, with confidential, organised data.',
            'h1' => 'Hospital and healthcare dashboards',
            'lead' => 'From patient satisfaction to the doctors’ roster, we put your facility’s numbers on one clear dashboard.',
            'body' => [
                'Health facilities hold a lot of sensitive data: appointments, visits, satisfaction surveys, rosters and inspection rounds. We have built dashboards for hospitals, health centres and health clusters that bring this data together so management can track performance and decide.',
                'We handle health data with full confidentiality and use demo data in every sample we show.',
            ],
            'boards' => [
                ['t' => 'Patient experience and satisfaction', 'd' => 'Satisfaction, complaints and waiting times by clinic and period.'],
                ['t' => 'Doctor rosters and shifts', 'd' => 'Who is on duty, leave, and morning/evening clinic allocation.'],
                ['t' => 'Health inspection rounds', 'd' => 'Round results, open findings and closure tracking.'],
                ['t' => 'Pharmacy sales and stock', 'd' => 'Top-selling items, margins and stock by branch.'],
                ['t' => 'Health KPIs', 'd' => 'Core management KPIs on one page for senior leadership.'],
            ],
            'faq' => [
                ['q' => 'How do you handle confidential health data?', 'a' => 'We use the data for your project only, can work without patient names, and sign an NDA on request.'],
                ['q' => 'Can the dashboard be in Excel instead of Power BI?', 'a' => 'Yes, we have built Excel dashboards for doctor rosters and health centres because their teams use Excel daily.'],
            ],
        ],
        'education' => [
            'name' => 'Education',
            't' => 'Education & School Dashboards and KPI Reports | E-Data 360',
            'd' => 'Power BI and Excel dashboards for schools and education departments: school performance, student health, student counselling and programmes, plus KPI decks for management.',
            'h1' => 'Education and school dashboards',
            'lead' => 'Your schools, students and programmes in clear numbers you can compare and track.',
            'body' => [
                'Education departments and schools gather a lot of data on students, teachers and programmes, often spread across files and reports. We have built dashboards, KPIs and decks for education staff that bring it together and make comparing schools and periods easy.',
                'We also design interactive KPI decks for regular meetings.',
            ],
            'boards' => [
                ['t' => 'School performance', 'd' => 'Schools compared on core KPIs by stage and period.'],
                ['t' => 'Student health', 'd' => 'Screenings, cases and follow-up by school.'],
                ['t' => 'Student counselling', 'd' => 'Cases, programmes and completion rates.'],
                ['t' => 'Programmes and activities', 'd' => 'Beneficiaries and programme reach by region.'],
                ['t' => 'KPI presentations', 'd' => 'An interactive deck with management KPIs, ready for the meeting.'],
            ],
            'faq' => [
                ['q' => 'Do you build dashboards for one employee, not the whole organisation?', 'a' => 'Yes, much of our work is for staff preparing reports for their departments, built on their own files.'],
                ['q' => 'Can we present the KPIs in PowerPoint?', 'a' => 'Yes, we design interactive KPI decks or turn a Power BI dashboard into a presentation.'],
            ],
        ],
        'government' => [
            'name' => 'Government',
            't' => 'KPI Dashboards for Government Entities | E-Data 360',
            'd' => 'Power BI dashboards and KPIs for government entities: project and contract tracking, community programmes and labour-market indicators, with decks for senior management.',
            'h1' => 'KPI dashboards for government entities',
            'lead' => 'Your KPIs, projects and programmes on one dashboard, ready to present to management.',
            'body' => [
                'Government entities track many KPIs, projects and programmes and owe management regular reports. We have built dashboards for staff in municipalities, authorities, ministries and health clusters, using their own files and presenting them clearly.',
                'We keep the data confidential and hand over files the entity’s team can refresh itself.',
            ],
            'boards' => [
                ['t' => 'Project tracking', 'd' => 'Progress, delayed projects and amounts by project and owner.'],
                ['t' => 'Financial contracts', 'd' => 'Contract values, spend, remaining amounts and end dates.'],
                ['t' => 'Community programmes', 'd' => 'Beneficiaries and programme reach by region and group.'],
                ['t' => 'Labour-market indicators', 'd' => 'Participation and employment indicators by sector and period.'],
                ['t' => 'Requests and reports log', 'd' => 'Completed and pending requests and their ages by department.'],
            ],
            'faq' => [
                ['q' => 'Can you work without our data leaving the entity?', 'a' => 'Yes. We design the dashboard on demo data with the same columns, and your team connects it to the real data internally.'],
                ['q' => 'Do you follow the entity’s visual identity?', 'a' => 'Yes, dashboards and decks use the entity’s colours, fonts and logo.'],
            ],
        ],
        'hr' => [
            'name' => 'Human resources',
            't' => 'HR Dashboards in Power BI and Excel | E-Data 360',
            'd' => 'HR dashboards: headcount, recruitment, attendance and leave, performance reviews and task tracking, in Power BI or Excel.',
            'h1' => 'HR dashboards',
            'lead' => 'Understand your team: headcount, hiring, performance and leave on one dashboard.',
            'body' => [
                'HR tracks data for every employee: hiring, attendance, leave, reviews and training. We bring it together in a dashboard that shows the full picture and helps managers see where to step in.',
                'We have built HR dashboards in Power BI and Excel for companies and entities of every size, plus a full staff management system.',
            ],
            'boards' => [
                ['t' => 'Headcount and distribution', 'd' => 'By department, nationality, job title and age.'],
                ['t' => 'Recruitment', 'd' => 'Open roles, applicants and hiring stages.'],
                ['t' => 'Attendance and leave', 'd' => 'Absence, lateness and leave by period.'],
                ['t' => 'Performance reviews', 'd' => 'Top performers and those needing follow-up by team.'],
                ['t' => 'Task tracking', 'd' => 'Completed and late tasks for each employee.'],
            ],
            'faq' => [
                ['q' => 'Our staff data is in several files. Is that fine?', 'a' => 'Yes, we merge the files and unify columns and names before building the dashboard.'],
                ['q' => 'Can we get a full system instead of a dashboard?', 'a' => 'Yes, we build systems for staff, attendance and tasks with a dashboard inside.'],
            ],
        ],
        'sales-and-business' => [
            'name' => 'Sales and business',
            't' => 'Sales and Financial Performance Dashboards | E-Data 360',
            'd' => 'Sales, financial and operations dashboards for companies, shops, restaurants, real estate, hotels and factories: profit, products, branches and customers.',
            'h1' => 'Sales and business dashboards',
            'lead' => 'See which product really earns, and which branch needs attention, on one dashboard.',
            'body' => [
                'Sales figures alone are not enough: sales can rise while profit falls. We design dashboards that link sales to costs, stock and customers so you see the real picture of your business.',
                'We have worked with shops, restaurants, real-estate firms, hotels, factories and delivery companies, and every dashboard is built around the owner’s own questions.',
            ],
            'boards' => [
                ['t' => 'Sales and profit', 'd' => 'By product, branch and period, with the real margin.'],
                ['t' => 'Customers', 'd' => 'Top buyers and customers who stopped buying.'],
                ['t' => 'Stock and suppliers', 'd' => 'Slow-moving items and the right supplier decision.'],
                ['t' => 'Operations', 'd' => 'Production, delivery and bookings by period.'],
                ['t' => 'Marketing campaigns', 'd' => 'Campaign results and cost per customer by channel.'],
            ],
            'faq' => [
                ['q' => 'Our data comes from an accounting system. Can you use it?', 'a' => 'Usually yes; most systems export Excel or CSV, and we build on that.'],
                ['q' => 'Can we see the real profit of each product?', 'a' => 'Yes, we link sales to costs so you see each product and branch margin.'],
            ],
        ],
    ],
];
