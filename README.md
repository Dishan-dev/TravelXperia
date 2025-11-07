# Blog Project

## Overview
This project is a simple blog application that allows users to create, read, update, and delete blog posts. It includes user authentication features, enabling users to register, log in, and manage their posts.

## Project Structure
```
blog
├── index.php                # Main entry point for the application
├── assets                   # Contains CSS and JavaScript files
│   ├── css
│   │   └── landing.css      # Styles for the landing page and slider
│   └── js
│       └── slider.js        # JavaScript functionality for the slider
├── src                      # Source files for handling blog operations
│   ├── create_post.php      # Handles creation of new blog posts
│   ├── delete_post.php      # Manages deletion of blog posts
│   ├── fetch_posts.php      # Retrieves blog posts from the database
│   ├── update_post.php      # Handles updating of existing blog posts
│   └── auth
│       ├── login_action.php  # Processes user login actions
│       ├── logout.php        # Manages user logout actions
│       └── register_action.php # Processes user registration actions
├── config                   # Configuration files
│   ├── auth.php             # Authentication-related functions and configurations
│   ├── db.php               # Database connection settings
│   ├── header.php           # Header section with navigation bar
│   └── footer.php           # Footer section of the website
├── views                    # Contains view files for different pages
│   ├── landing.php          # Content for the landing page
│   ├── about.php            # Content for the About page
│   ├── contact.php          # Content for the Contact page
│   ├── edit.php             # Allows users to edit existing blog posts
│   ├── home.php             # Content for the Home page
│   ├── login.php            # Login form for users
│   ├── new.php              # Allows users to create a new blog post
│   ├── post.php             # Displays a single blog post
│   └── register.php         # Registration form for new users
└── README.md                # Documentation for the project
```

## Features
- User authentication (registration, login, logout)
- Create, read, update, and delete blog posts
- Responsive design with a slider on the landing page
- Navigation bar for easy access to different sections of the blog

## Getting Started
1. Clone the repository to your local machine.
2. Set up a local server (e.g., XAMPP) and place the project in the `htdocs` directory.
3. Configure the database settings in `config/db.php`.
4. Import the database schema if provided.
5. Access the application via your web browser at `http://localhost/blog`.

## Future Enhancements
- Implement comments on blog posts
- Add categories and tags for posts
- Improve the UI/UX design
- Optimize for SEO

## License
This project is open-source and available under the MIT License.