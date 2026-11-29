# AI Builds My Website

An AI-powered website generation platform built with Laravel, MySQL, and Google Gemini AI.

The application allows business owners to provide their business information and reference materials, generate a professional website using AI, customize its content and design, and publish it online.

## Project Overview

**AI Builds My Website** simplifies website creation for businesses that may not have the technical knowledge or resources to build a website from scratch.

Business owners can provide their business details and supporting information. The application processes the available information and uses AI to generate website content and designs.

Owners can then review, edit, customize, and publish their generated websites.

## Key Features

- **Business Management:** Add and manage business information.
- **Document Processing:** Upload business documents and extract relevant information.
- **Fact Review:** Review extracted business information before using it for website generation.
- **AI Website Generation:** Generate website content and designs using Google Gemini AI.
- **Multiple Generation Options:** Support for AI-generated and application-generated website designs.
- **Website Customization:** Edit website content, sections, themes, and design settings.
- **Live Preview:** Preview websites before publishing.
- **Website Publishing:** Publish and unpublish generated websites.
- **Public Business Websites:** Provide publicly accessible business websites.
- **Product and Course Catalogue:** Display business products, services, or courses.
- **Customer Enquiries:** Allow visitors to submit enquiries through public websites.
- **Owner Dashboard:** Manage businesses, websites, products, and enquiries.
- **Analytics:** Display website statistics, product information, and enquiry activity.
- **Website Visit Tracking:** Track public page visits across published websites.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | Backend programming language |
| Laravel | Backend application framework |
| MySQL | Database |
| Google Gemini AI | AI-powered content and website generation |
| Blade | Dynamic frontend rendering |
| HTML5 | Website structure |
| CSS3 | Styling and responsive layouts |
| JavaScript | Frontend interactions |
| Composer | PHP dependency management |
| Vite / npm | Frontend asset management |

## Application Workflow

1. A business owner registers and accesses the application.
2. The owner adds business information.
3. Supporting documents and other available business references can be provided.
4. The application extracts and processes relevant business information.
5. The owner reviews the extracted information.
6. The application generates a website using the available business information.
7. The owner previews and customizes the generated website.
8. The owner publishes the website.
9. Visitors can browse the public website and submit enquiries.
10. The owner monitors website activity through the dashboard.

## Requirements

Before installing the project, ensure you have:

- PHP 8.3 or later
- Composer
- MySQL
- Node.js and npm
- Google Gemini API key

## Installation and Setup

### 1. Clone the Repository

```bash
git clone https://github.com/afzalansari706/ai-builds-my-website
```

Navigate into the project directory:

```bash
cd AI-Builds-My-Website
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Configure Environment Variables

Copy the example environment file:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the Database

Create a MySQL database for the application.

Update the database configuration in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_builds_my_website
DB_USERNAME=root
DB_PASSWORD=
```

Use your own database credentials.

### 5. Configure Gemini AI

Add your Google Gemini API key to the `.env` file:

```env
GEMINI_API_KEY=your_gemini_api_key
```

Never publish your actual API key or commit your `.env` file to GitHub.

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Install Frontend Dependencies

```bash
npm install
```

Build the frontend assets:

```bash
npm run build
```

### 8. Create the Storage Link

```bash
php artisan storage:link
```

### 9. Start the Application

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## Environment Configuration

The application uses environment variables for database connections, application configuration, and external API credentials.

The `.env.example` file provides a template for configuring the application.

Actual credentials and API keys must remain private.

## Security Considerations

- API keys and database credentials must not be committed to version control.
- The actual `.env` file must remain excluded from Git.
- Business information should be handled carefully.
- AI-generated information should be reviewed before publication.
- User-provided content should be validated and sanitized before rendering.

## Project Purpose

This project was developed as a full-stack web development internship assignment.

It demonstrates the integration of Laravel, MySQL, and generative AI to simplify business website creation through an automated yet customizable workflow.

---
**Project:** AI Builds My Website  
**Backend Framework:** Laravel  
**Database:** MySQL  
**AI Integration:** Google Gemini