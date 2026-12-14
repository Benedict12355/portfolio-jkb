# Team Portfolio — Ignacio, Dizon & Selda

A CodeIgniter 4 web portfolio for the BS Information Systems team at City College of Calapan.

## Members

- **Katrina Joyce Ignacio** — Technical Writer / Project Manager
- **Janon Timothy A. Dizon** — System Analyst (Design)
- **Mark Benedict Selda** — Programmer

## Module Ownership

| Member | Module(s) |
| :--- | :--- |
| **Katrina Joyce Ignacio** | Documentation, project planning, Home/About profile content (Katrina), School VMP content, Contact page content, README |
| **Janon Timothy A. Dizon** | System design, UI/UX design, process flow design, and layout/visual design of the portfolio pages |
| **Mark Benedict Selda** | Frontend/backend implementation, `index.php`, `Pages.php` controller, Developer Info page, Projects page, Docker/Railway deployment setup |

## How to Install and Run

### Requirements
- PHP 8.2 or higher
- Composer
- XAMPP
- Git

### Local Setup (XAMPP)
1. Clone the repository into `C:\xampp\htdocs`:
   ```bash
   git clone https://github.com/Benedict12355/portfolio-jkb.git
   cd portfolio-jkb

2. Install dependencies:
   composer install

3. Copy env to .env and set:
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

4. open terminal and type php spark serve

5. Open in browser: http://localhost:8080

Class and Object appear in app/Controllers/Home.php at line 5 (class Home extends BaseController) and in app/Controllers/Pages.php at line 5 (class Pages extends BaseController), where each controller is defined as a class and instantiated as an object by the CodeIgniter router. Inheritance is shown on the same lines in both Home.php and Pages.php through the extends BaseController keyword, allowing both controllers to reuse the shared properties and methods of BaseController. Abstraction is found in app/Controllers/BaseController.php at line 15, where the base class provides common helper methods that hide framework bootstrapping details from the child controllers. Encapsulation appears in app/Controllers/Pages.php across lines 7–98, where project data arrays and validation rules are kept inside controller methods, and in app/Config/App.php across lines 19–137, where configuration values such as $baseURL, $indexPage, $allowedHostnames, and $CSPEnabled are stored as class properties. Object instantiation and method calling occur in public/index.php at line 49 ($paths = new Paths();) and line 54 (Boot::bootWeb($paths)), where the Paths object is created and passed to the boot method. Polymorphism / method overriding is demonstrated in app/Controllers/Pages.php at line 72 (public function contactSubmit()), which defines route-specific validation behavior separate from the other controller actions.
