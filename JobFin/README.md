# JobFinder - Smart Job Matching System

A comprehensive job finder platform built with PHP, MySQL, and Tailwind CSS that intelligently matches job seekers with opportunities based on their skills and experience.

## 🌟 Key Features

### For Job Seekers (Applicants)
- **Smart Profile Setup**: Multi-step "Get Started" wizard to build comprehensive profile
- **Intelligent Job Matching**: Advanced algorithm that matches jobs based on:
  - Skills and proficiency levels
  - Experience level
  - Salary expectations
  - Location preferences
- **Auto-Filtered Job Browsing**: Only see jobs you're qualified for
- **Match Percentage**: Visual indicators showing how well you match each job
- **Easy Application**: Apply with one click using saved profile
- **Application Tracking**: Monitor all your applications and their status
- **Save Jobs**: Bookmark interesting positions for later
- **Personalized Dashboard**: See matched jobs and application statistics

### For Employers
- **Job Posting**: Create detailed job listings with required skills
- **Skill-Based Requirements**: Define specific skills and proficiency levels needed
- **Application Management**: Review and manage all applications
- **Candidate Filtering**: Find qualified candidates based on skills
- **Company Profile**: Showcase your company to attract talent
- **Dashboard Analytics**: Track job performance and applications

### Smart Matching Algorithm
The system automatically filters jobs for applicants based on:
1. **Skill Matching**: Compares applicant skills with job requirements
2. **Experience Level**: Only shows jobs matching their experience
3. **Required Skills**: Ensures all mandatory skills are met
4. **Proficiency Levels**: Matches skill proficiency requirements
5. **Match Percentage**: Calculates compatibility score

## 🚀 Installation

### Prerequisites
- XAMPP (or similar PHP/MySQL environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser

### Setup Steps

1. **Copy Files**
   - Place the `JobFin` folder in your XAMPP htdocs directory
   - Path should be: `C:/xampp/htdocs/JobFin`

2. **Create Database**
   - Start XAMPP (Apache and MySQL)
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Import the database schema:
     - Click "Import" tab
     - Choose file: `database/schema.sql`
     - Click "Go" to execute
   - This will create the `jobfinder` database with all tables and sample data

3. **Configure Database Connection**
   - Open `config/database.php`
   - Update credentials if needed (default: root with no password)
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'jobfinder');
   ```

4. **Set Base URL**
   - Open `config/config.php`
   - Update `BASE_URL` if your setup is different:
   ```php
   define('BASE_URL', 'http://localhost/JobFin');
   ```

5. **Create Upload Directories**
   - The system will auto-create these, but you can create manually:
     - `uploads/resumes/`
     - `uploads/profiles/`
     - `uploads/logos/`

6. **Access Application**
   - Open browser and go to: `http://localhost/JobFin`

## 📁 Project Structure

```
JobFin/
├── applicant/              # Applicant pages
│   ├── dashboard.php       # Dashboard with matched jobs
│   ├── get-started.php     # Profile setup wizard
│   ├── browse-jobs.php     # Job search with filters
│   ├── view-job.php        # Job details
│   ├── apply-job.php       # Application form
│   ├── my-applications.php # Application tracking
│   └── saved-jobs.php      # Saved jobs
├── employer/               # Employer pages
│   ├── dashboard.php       # Employer dashboard
│   ├── post-job.php        # Create job posting
│   ├── jobs.php            # Manage jobs
│   ├── applications.php    # Review applications
│   └── profile.php         # Company profile
├── auth/                   # Authentication
│   ├── login.php           # Login page
│   ├── register.php        # Registration
│   └── logout.php          # Logout handler
├── api/                    # API endpoints
│   ├── save-job.php        # Save job
│   └── unsave-job.php      # Unsave job
├── config/                 # Configuration
│   ├── config.php          # App configuration
│   └── database.php        # Database connection
├── database/               # Database files
│   └── schema.sql          # Database schema
├── includes/               # Reusable components
│   ├── applicant_nav.php   # Applicant navigation
│   └── employer_nav.php    # Employer navigation
├── uploads/                # Upload directory
│   ├── resumes/            # Resume files
│   ├── profiles/           # Profile images
│   └── logos/              # Company logos
├── index.php               # Landing page
└── README.md               # This file
```

## 🎯 How It Works

### For Job Seekers

1. **Register**: Create account as "Job Seeker"
2. **Get Started Wizard**: Complete 3-step profile setup
   - Step 1: Basic information (name, location, bio)
   - Step 2: Experience & preferences (level, availability, salary)
   - Step 3: Skills selection (choose and rate your skills)
3. **Browse Jobs**: View jobs filtered by your profile
   - See match percentage for each job
   - Only qualified jobs are shown
   - Use advanced filters
4. **Apply**: Submit applications with cover letter and resume
5. **Track**: Monitor application status

### For Employers

1. **Register**: Create account as "Employer"
2. **Company Profile**: Set up company information
3. **Post Jobs**: Create detailed job listings
   - Define required skills and proficiency
   - Set experience level
   - Specify salary range
4. **Review**: Manage applications from qualified candidates
5. **Track**: Monitor job performance

## 💡 Smart Matching Logic

The system uses a sophisticated matching algorithm:

```sql
-- Matches jobs where:
1. Applicant has ALL required skills
2. Experience level matches
3. Skill proficiency meets minimum requirements
4. Calculates match percentage based on total skills
```

Match Score Formula:
```
Match % = (Matched Skills / Total Job Skills) × 100
```

Rating System:
- 70%+ = Excellent Match (Green)
- 40-69% = Good Match (Yellow)
- Below 40% = Partial Match (Gray)

## 🗄️ Database Schema

### Main Tables
- **users**: User accounts (applicants & employers)
- **applicant_profiles**: Job seeker profiles
- **employer_profiles**: Company profiles
- **jobs**: Job postings
- **skills**: Master skills list
- **applicant_skills**: User skills with proficiency
- **job_skills**: Required skills per job
- **applications**: Job applications
- **saved_jobs**: Bookmarked jobs
- **notifications**: System notifications

## 🔐 Security Features

- Password hashing (bcrypt)
- SQL injection protection (prepared statements)
- XSS prevention (input sanitization)
- Session management
- File upload validation
- User type verification

## 🎨 Design Features

- **Tailwind CSS**: Modern, responsive design
- **Font Awesome**: Comprehensive icon set
- **Mobile-First**: Fully responsive on all devices
- **Color-Coded Status**: Visual indicators for quick recognition
- **Interactive UI**: Smooth transitions and hover effects

## 📊 Key Statistics Tracked

- Total active jobs
- Applications submitted
- Interview invitations
- Match success rate
- Job views
- Application status

## 🔧 Customization

### Adding New Skills
```sql
INSERT INTO skills (name, category) VALUES ('Skill Name', 'Category');
```

### Adding Job Categories
```sql
INSERT INTO categories (name, description, icon) VALUES ('Category', 'Description', 'icon-name');
```

### Modifying Match Algorithm
Edit the query in `applicant/dashboard.php` to adjust matching criteria.

## 📝 Default Data

The system comes pre-loaded with:
- 12 job categories
- 50+ common skills across multiple categories
- Sample data structure ready for your content

## 🐛 Troubleshooting

### Database Connection Error
- Verify MySQL is running in XAMPP
- Check credentials in `config/database.php`
- Ensure `jobfinder` database exists

### File Upload Issues
- Check folder permissions (should be writable)
- Verify `upload_max_filesize` in php.ini
- Ensure `uploads/` directory exists

### Blank Page
- Enable error reporting in `config/config.php`
- Check PHP error logs
- Verify all required files exist

### Jobs Not Showing
- Complete your profile first (all 3 steps)
- Add skills to your profile
- Ensure jobs exist with matching criteria

## 🚀 Future Enhancements

Potential features to add:
- Email notifications
- Resume parsing
- Video interviews
- Chat messaging
- Advanced analytics
- AI-powered recommendations
- Salary insights
- Company reviews
- Skill assessments
- Mobile app

## 📄 License

This project is open-source and available for educational and commercial use.

## 👥 Support

For issues or questions:
1. Check the troubleshooting section
2. Review the code comments
3. Check database schema
4. Verify configuration settings

## 🎉 Credits

Built with:
- PHP
- MySQL
- Tailwind CSS
- Font Awesome
- Modern web standards

---

**Happy Job Hunting! 🎯**
