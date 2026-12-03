# Technical Decisions

## Project: AI Builds My Website

This document describes the key technical decisions, architectural choices, and implementation considerations made during the development of AI Builds My Website.

## 1. Backend Framework — Laravel

**Decision:** Use Laravel as the backend framework.

**Reason:**
- Provides structured application architecture through MVC.
- Offers built-in routing, authentication support, validation, and database integration.
- Eloquent ORM simplifies database operations and relationships.
- Blade supports dynamic rendering of website pages.
- Provides a maintainable foundation for expanding the application.

## 2. Database — MySQL

**Decision:** Use MySQL for persistent application data.

**Reason:**
- Provides reliable relational data storage.
- Supports relationships between users, businesses, websites, products, and enquiries.
- Allows structured storage and retrieval of business information.
- Integrates with Laravel through Eloquent ORM and migrations.

## 3. AI Integration — Google Gemini

**Decision:** Integrate Google Gemini AI for processing business information and generating website content and designs.

**Reason:**
- Helps automate website creation.
- Reduces the amount of manual content preparation.
- Supports generating business-specific website content.
- Provides flexibility through configurable model and API settings.

The Gemini API key, model, and API URL are configured through environment variables rather than hardcoded credentials.

## 4. Business Information and Fact Review

**Decision:** Process business information and supporting documents before generating websites.

**Reason:**
- Helps collect relevant information about each business.
- Allows owners to review extracted information.
- Reduces the risk of publishing incorrect or invented business details.
- Gives the website generation process access to reviewed business information.

## 5. Website Generation Architecture

**Decision:** Provide both AI-powered website generation and application-managed website generation.

**Reason:**
- Gives owners flexibility in how their websites are generated.
- Allows website generation to use structured business information.
- Separates content generation from website presentation.
- Makes it easier to maintain and improve website generation logic.

## 6. Dynamic Website Rendering

**Decision:** Use Laravel Blade templates to render public business websites dynamically.

**Reason:**
- Allows website content to be displayed using database information.
- Supports reusable layouts and components.
- Separates presentation from backend application logic.
- Makes website updates easier to manage.

## 7. Website Customization and Publishing

**Decision:** Allow owners to preview, edit, customize, publish, and unpublish their generated websites.

**Reason:**
- AI-generated websites may require manual adjustments.
- Owners should be able to review their websites before making them public.
- Publishing controls provide flexibility over website visibility.
- Separating preview and public access helps maintain a controlled publishing workflow.

## 8. Product and Course Catalogue

**Decision:** Support business-specific catalogue information such as products, services, and courses.

**Reason:**
- Different business categories require different types of content.
- A coaching institute may display courses, while an eyewear business may display products.
- Structured catalogue data helps maintain consistent information.
- Dynamic rendering makes catalogue updates easier.

## 9. Customer Enquiries

**Decision:** Provide an enquiry mechanism on public business websites.

**Reason:**
- Allows visitors to contact businesses.
- Stores enquiry information for owners.
- Makes the generated website useful beyond displaying business information.

## 10. Dashboard and Analytics

**Decision:** Provide an owner dashboard for managing business activity.

**Reason:**
- Centralizes business and website management.
- Displays website, catalogue, and enquiry statistics.
- Helps owners monitor customer enquiries and public website visits.
- Provides a convenient management interface.

## 11. Website Visit Tracking

**Decision:** Maintain a visit counter for published public websites.

**Reason:**
- Gives owners a basic indication of public website activity.
- Allows total page visits to be displayed on the dashboard.
- Keeps visit tracking associated with individual websites.

The current implementation counts public page requests, rather than unique visitors.

## 12. Generated Content Security

**Decision:** Validate and sanitize generated website content before rendering it.

**Reason:**
- AI-generated HTML and CSS should not automatically be treated as trusted content.
- Sanitization helps reduce the risk of unsafe markup.
- Protects the public website rendering process from potentially harmful generated content.

## 13. Environment Configuration

**Decision:** Store application configuration and sensitive credentials in environment variables.

**Reason:**
- Keeps API keys and database credentials outside application source code.
- Allows different configurations for local and production environments.
- Makes the project easier to configure on another developer's machine.

The actual `.env` file is not intended to be committed to the public repository. The `.env.example` file provides a configuration template.

## 14. Maintainability

**Decision:** Organize functionality into Laravel controllers, models, services, migrations, routes, and Blade views.

**Reason:**
- Separates application responsibilities.
- Makes individual features easier to maintain.
- Reduces unnecessary coupling between components.
- Provides a foundation for future improvements.

## 15. Edge Case Handling and Failure Recovery

The application considers several edge cases that can occur when collecting business information and generating websites.

### Duplicate Business Information

The application checks business names and city information to identify potential duplicate business entries. This helps reduce accidental duplicate registrations.

### Conflicting Information from Sources

Information collected from different sources may contain conflicting details, such as different phone numbers or business descriptions.

The fact-review process allows business owners to review and confirm information before it is used for website generation. This helps reduce the risk of publishing unverified or conflicting details.

### Unavailable Social Media Sources

Social media platforms may restrict automated access or prevent content extraction.

Unavailable source content should not be treated as verified business information. Other available sources and owner-confirmed information can be used instead.

### Untrusted Instructions in Uploaded Documents

Uploaded documents are intended to provide business information for website generation. Content extracted from these documents should be treated as source material rather than trusted application instructions.

The application also validates and sanitizes generated website content before rendering it.

### AI Service Failure and Fallback

The application provides an alternative Laravel-based website generation mechanism when AI-powered generation is unavailable.

This allows owners to continue generating websites using structured business information without depending entirely on the external AI service.

## 16. Scope Decisions — What We Cut

To keep the project focused on its primary objective and complete the core website-generation workflow, the following capabilities were kept outside the current implementation:

- **Custom Domain Management:** Automatic domain purchasing and custom domain configuration were not included.
- **Advanced Visitor Analytics:** The current implementation tracks public page visits, not unique visitors or detailed visitor behaviour.
- **Payment Gateway Integration:** Online payments and subscription management were not included because they were outside the core assignment requirements.
- **Advanced Third-Party Integrations:** Full automated integration with every social media platform and external business listing service was not included, particularly where platform access or scraping restrictions apply.

These decisions helped prioritize business information processing, AI website generation, editing, publishing, and business management.

## 17. Future Improvements — What's Next

Potential improvements for future versions include:

- Production deployment with custom domain support.
- More business-specific website layouts and design options.
- Advanced analytics, including unique visitors and traffic trends.
- More reliable background processing for lengthy AI and document-processing tasks.
- Expanded integrations with social media and business listing platforms using their official APIs where available.
- More comprehensive automated testing and monitoring.
- Improved AI failure recovery and processing reliability.
- Stronger automated protection against malicious instructions embedded in uploaded documents.
- Improved monitoring and recovery for unavailable external sources.

These improvements can extend the platform while preserving its existing architecture and core functionality.

---

## Conclusion

The technical decisions behind AI Builds My Website focus on combining structured business data, generative AI, customizable website generation, and centralized business management.

The overall architecture aims to make website creation easier for business owners while keeping the generated websites editable, manageable, and reviewable.