# RM Trace – Global Shipment Visibility & Tracking Platform

## 1. Project Overview

**RM Trace** is a web-based Global Shipment Visibility and Tracking Platform developed using Laravel. The application is designed to help administrators, logistics operators, and customers manage shipments, monitor delivery progress, track shipment routes, estimate delivery times, and handle operational exceptions.

RM Trace provides centralized shipment information, interactive route visualization, shipment status monitoring, and operational performance indicators through role-based dashboards.

The platform supports international logistics operations using different transportation modes, including road, sea, and air freight.

## 2. Project Objectives

The main objectives of RM Trace are:

- Centralize shipment and logistics information.
- Provide shipment tracking and delivery status monitoring.
- Visualize shipment routes and locations on an interactive map.
- Estimate delivery times and identify potential delays.
- Record and manage shipment exceptions.
- Provide operational dashboards and logistics KPIs.
- Support multiple user roles with controlled access.
- Provide REST API endpoints for shipment-related data.

## 3. Main Features

### 3.1 Shipment Management

- Create, view, update, and manage shipment records.
- Generate unique shipment tracking numbers.
- Store sender and recipient information.
- Manage shipment items and cargo details.
- Configure transportation preferences.
- Associate shipments with customers, carriers, and scenarios.

### 3.2 Shipment Tracking

- Monitor shipment status throughout its lifecycle.
- Record tracking events and timestamps.
- Display shipment tracking history.
- Associate tracking events with relevant locations.

### 3.3 Route Planning and Map Visualization

- Automatically generate shipment routes.
- Support road, sea, and air transportation.
- Display shipment route information on an interactive map.
- Show route distance and estimated travel duration.
- Visualize shipment locations using geographic coordinates.

### 3.4 ETA and Delay Monitoring

- Display estimated delivery information.
- Compare estimated and actual delivery times.
- Identify early, on-schedule, and delayed shipments.
- Apply scenario-based delay thresholds.

### 3.5 Shipment Exception Management

- Record shipment exceptions.
- Assign exception severity levels.
- Monitor open and resolved exceptions.
- Record exception reporting and resolution times.

### 3.6 Dashboard and Analytics

- Display shipment performance indicators.
- Monitor total, in-transit, delivered, and delayed shipments.
- Monitor open shipment exceptions.
- Visualize shipment status and carrier information.
- Display shipment routes and operational locations.

### 3.7 Notifications and Audit Logging

- Provide shipment-related notifications.
- Record important application activities.
- Store user-related audit information for operational monitoring.

## 4. Logistics Scenario Configuration

RM Trace supports three logistics scenarios. Each scenario has its own international route, delay threshold, primary exception type, and key performance indicator (KPI).

| Parameter | Scenario A | Scenario B | Scenario C |
|---|---|---|---|
| Route | Southeast Asia → Europe | Asia → North America | Southeast Asia → Australia |
| Delay Threshold | 12 hours | 18 hours | 24 hours |
| Primary Exception | `CUSTOMS_HOLD` | `WEATHER_DELAY` | `DOCUMENTATION_ISSUE` |
| KPI | On-Time Delivery Rate | Average Delay Duration | Exception Resolution Time |


## 5. User Roles and Access Control

RM Trace implements role-based access control with three primary user roles.

### 5.1 Administrator

The Administrator manages the overall application, including:

- User accounts and account status.
- Carrier information.
- Location data.
- Shipment scenarios.
- Shipment records.
- Operational monitoring.
- Audit logs.

### 5.2 Logistics Operator

The Logistics Operator manages daily logistics operations, including:

- Viewing and managing shipment operations.
- Updating shipment status.
- Recording tracking events.
- Managing shipment exceptions.
- Monitoring routes and delivery progress.
- Viewing operational notifications and dashboards.

### 5.3 Customer

Customers can access information related to their own shipments, including:

- Viewing their shipment records.
- Monitoring shipment progress.
- Viewing tracking history.
- Checking delivery estimates and delays.
- Viewing shipment routes and relevant notifications.

### 5.4 Access Rights Matrix

| Feature | Administrator | Logistics Operator | Customer |
|---|---|---|---|
| Access Dashboard | Full | Full | Own |
| Manage Users | Full | No | No |
| Manage Carriers | Full | No | No |
| Manage Locations | Full | No | No |
| Manage Shipment Scenarios | Full | No | No |
| View All Shipments | Full | Full | No |
| Create Shipments | Full | Manage | Own* |
| Update Shipment Information | Full | Manage | Own* |
| Delete Shipments | Full | No | No |
| Update Shipment Status | Full | Manage | No |
| Create Tracking Events | Full | Manage | No |
| View Tracking History | Full | Full | Own |
| View Routes and Maps | Full | Full | Own |
| View ETA and Delays | Full | Full | Own |
| Manage Exceptions | Full | Manage | No |
| View Relevant Exceptions | Full | Full | Own |
| View Notifications | Full | Full | Own |
| View Audit Logs | Full | No | No |

*Customer shipment creation and update permissions depend on the authorization rules implemented in the application. Customer access to shipment information must be restricted to shipments belonging to that customer.*

## 6. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3 | Backend programming language |
| Laravel 12 | Web application framework |
| MySQL / MariaDB | Relational database |
| Blade | Server-side templating |
| Tailwind CSS | User interface styling |
| JavaScript | Frontend interactions |
| Alpine.js | Lightweight frontend interactions |
| Chart.js | Dashboard charts |
| Leaflet.js | Interactive maps |
| OpenStreetMap | Map tile provider |
| Geoapify | Geocoding and geographic services |
| Laravel Sanctum | API authentication |
| Composer | PHP dependency management |
| Node.js and npm | Frontend dependency management |
| Git and GitHub | Version control and source code hosting |

## 7. Application Architecture

RM Trace follows the Laravel Model-View-Controller (MVC) architecture.

### Architecture Components

- **Model:** Handles database records and relationships.
- **View:** Displays application pages using Blade templates.
- **Controller:** Processes user requests and application logic.
- **Middleware:** Handles authentication, account status, and role authorization.
- **Service:** Handles specialized operations such as geocoding and route planning.
- **Database:** Stores shipment and logistics information.
- **External Services:** Provide geographic and map-related functionality.

### Architecture Diagram

```mermaid
flowchart TD
    A[Users] --> B[Laravel Web Application]
    B --> C[Authentication and Middleware]
    C --> D[Controllers]
    D --> E[Models]
    D --> F[Service Layer]
    E --> G[(MySQL / MariaDB)]
    F --> H[Geoapify]
    H --> F
    D --> I[Blade Views]
    I --> J[Chart.js]
    I --> K[Leaflet Maps]
    K --> L[OpenStreetMap]
```

## 8. Database Design

RM Trace uses a relational database to manage shipment operations and supporting information.

### 8.1 Main Business Tables

| Table | Description |
|---|---|
| `users` | Stores user accounts, roles, and account status |
| `shipments` | Stores shipment information and delivery details |
| `carriers` | Stores logistics carrier information |
| `locations` | Stores geographic locations and coordinates |
| `shipment_items` | Stores items associated with shipments |
| `tracking_events` | Stores shipment tracking history |
| `shipment_exceptions` | Stores shipment exceptions and resolution information |
| `notifications` | Stores user notifications |
| `audit_logs` | Stores application activity records |
| `shipment_scenarios` | Stores logistics scenario configurations |
| `shipment_routes` | Stores planned shipment route segments |

### 8.2 Supporting Laravel Tables

The application also uses framework and authentication tables:

- `password_reset_tokens`
- `sessions`
- `cache`
- `cache_locks`
- `jobs`
- `job_batches`
- `failed_jobs`
- `personal_access_tokens`

### 8.3 Database Relationships

| Relationship | Description |
|---|---|
| Users → Shipments | One user can have many shipments |
| Carriers → Shipments | One carrier can be associated with many shipments |
| Shipment Scenarios → Shipments | One scenario can be associated with many shipments |
| Locations → Shipments | Locations can be referenced as shipment origins or destinations |
| Shipments → Shipment Items | One shipment can contain many items |
| Shipments → Tracking Events | One shipment can have many tracking events |
| Locations → Tracking Events | One location can be referenced by many tracking events |
| Shipments → Shipment Exceptions | One shipment can have many exceptions |
| Shipments → Shipment Routes | One shipment can have multiple route segments |
| Locations → Shipment Routes | Locations can be referenced as route origins and destinations |
| Users → Notifications | One user can have many notifications |
| Shipments → Notifications | One shipment can be associated with many notifications |
| Users → Audit Logs | One user can have many audit log records |

### 8.4 Entity Relationship Diagram (ERD) and Access Control

The Entity Relationship Diagram (ERD) illustrates the database structure, primary keys, foreign keys, and relationships between the main entities in RM Trace.

The diagram also presents the access rights of the three user roles: Administrator, Logistics Operator, and Customer.
![RM Trace ERD and Access Control](docs/images/erd-rm-trace.png)
### 8.5 Database Integrity

The database uses foreign key constraints to maintain relationships between records.

Examples:

- Shipment items are deleted when their parent shipment is deleted.
- Tracking events are deleted when their parent shipment is deleted.
- Shipment exceptions are deleted when their parent shipment is deleted.
- Shipment routes are deleted when their parent shipment is deleted.
- Optional user, carrier, scenario, and location references can be set to NULL when the referenced record is deleted, according to their migration definitions.
- Route origin locations are required.
- Route destination locations can be nullable.
- `audit_logs.record_id` is not a direct foreign key; it is used together with `table_name` to identify the related record.

## 9. Shipment Lifecycle

The main shipment lifecycle is:

```mermaid
flowchart LR
    A[CREATED] --> B[BOOKED]
    B --> C[PICKED_UP]
    C --> D[IN_TRANSIT]
    D --> E[DELIVERED]
```

Additional statuses such as `DELAYED` and `CANCELLED` can be used to represent operational conditions.

When a shipment reaches `DELIVERED`, the actual delivery time is recorded.

## 10. Automatic Geocoding and Route Planning

RM Trace integrates geographic services to support shipment route planning.

### 10.1 Geocoding

Geoapify is used to convert shipment addresses into geographic coordinates.

The application can store:

- Sender latitude and longitude.
- Recipient latitude and longitude.
- Location coordinates for registered logistics locations.

### 10.2 Route Planning

The route planning service generates shipment route segments based on shipment addresses and transportation preferences.

Supported transportation preferences:

- `AUTO`
- `ROAD`
- `SEA`
- `AIR`

Route information can include:

- Route sequence.
- Transportation mode.
- Origin and destination locations.
- Route geometry.
- Distance in kilometers.
- Estimated duration.
- Estimated departure and arrival times.

### 10.3 Map Visualization

Leaflet.js and OpenStreetMap are used to display geographic information and shipment routes through interactive maps.

## 11. REST API

RM Trace provides REST API functionality using Laravel Sanctum for token-based authentication.

API functionality includes:

- Authentication and logout.
- User profile access.
- Shipment data management.
- Tracking event management.
- Carrier information.
- Location information.
- Shipment exception information.
- Notification access.

API routes use authentication and account-status middleware, with role-based restrictions where applicable.

### 11.1 API Authentication

Laravel Sanctum is used to issue and validate API access tokens.

Protected API requests require a valid authentication token.

## 12. Installation and Setup

### 12.1 Requirements

- PHP 8.3 or a compatible supported version.
- Composer.
- MySQL or MariaDB.
- Node.js and npm.
- Git.

### 12.2 Clone the Repository

```bash
git clone https://github.com/YOUR_USERNAME/RM-Trace.git
cd RM-Trace
```

Replace `YOUR_USERNAME` with the actual GitHub username.

### 12.3 Install Dependencies

```bash
composer install
npm install
```

### 12.4 Configure Environment

Copy the environment example file.

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Configure the database and application settings in `.env`:

```env
APP_NAME="RM Trace"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cargotrace_db
DB_USERNAME=root
DB_PASSWORD=

GEOAPIFY_API_KEY=your_geoapify_api_key
```

Use the actual database credentials and Geoapify API key for your environment. Do not commit private credentials to GitHub.

### 12.5 Generate Application Key

```bash
php artisan key:generate
```

### 12.6 Run Database Migrations

```bash
php artisan migrate
```

### 12.7 Build Frontend Assets

For development:

```bash
npm run dev
```

For production:

```bash
npm run build
```

### 12.8 Start the Laravel Server

```bash
php artisan serve
```

Open the application at:

```text
http://127.0.0.1:8000
```

## 13. Testing

Testing is important to verify the functionality and reliability of RM Trace.

The application can be tested through:

- User authentication and role access.
- Shipment creation and management.
- Shipment status updates.
- Tracking event recording.
- Route and map visualization.
- ETA and delay monitoring.
- Shipment exception management.
- Notification functionality.
- API authentication and endpoint access.
- Account activation and deactivation behavior.

Laravel's automated test suite can be executed using:

```bash
php artisan test
```

Test results should be documented based on the actual tests executed.

## 14. External Services and Integrations

| Service | Purpose |
|---|---|
| Geoapify | Address geocoding and geographic data |
| OpenStreetMap | Map tile data |
| Leaflet.js | Interactive map visualization |
| Laravel Sanctum | API authentication |

External service availability and API limits may affect some geographic features.

## 15. Security Features

RM Trace includes application security mechanisms such as:

- User authentication.
- Role-based access control.
- Account activation status checks.
- Password hashing through Laravel authentication.
- Session-based web authentication.
- Laravel Sanctum API token authentication.
- Middleware protection for restricted routes.
- Validation of incoming application requests.
- Audit logging for important activities.
- Customer shipment ownership restrictions where implemented.

Production environments should use HTTPS, secure environment variables, disabled debug mode, and appropriate database permissions.

## 16. Deployment

RM Trace can be deployed to a hosting platform that supports Laravel, PHP, and MySQL or MariaDB.

General deployment requirements include:

1. Connect the GitHub repository to the hosting provider.
2. Configure the required PHP version and dependencies.
3. Configure production environment variables.
4. Set up the production database.
5. Run database migrations.
6. Build frontend assets.
7. Configure the web server document root to Laravel's `public` directory.
8. Enable HTTPS.
9. Set `APP_ENV=production` and `APP_DEBUG=false`.
10. Verify application access and database connectivity.

Sensitive credentials must be stored in the hosting provider's environment-variable settings rather than committed to the repository.

## 17. Project Structure

```text
RM-Trace/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Services/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── web.php
│   └── api.php
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## 18. Future Development

Potential future improvements include:

- More advanced shipment analytics.
- Additional carrier integrations.
- More detailed transportation route optimization.
- Automated notifications for important shipment events.
- Enhanced operational reporting.
- Expanded API integrations.
- Additional monitoring and performance tools.

## 19. Project Information

| Item | Description |
|---|---|
| Project Name | RM Trace |
| Project Type | Global Shipment Visibility and Tracking Platform |
| Framework | Laravel 12 |
| Backend Language | PHP |
| Database | MySQL / MariaDB |
| Architecture | MVC |
| Authentication | Laravel Authentication and Sanctum |
| Map Integration | Leaflet.js and OpenStreetMap |
| Geocoding | Geoapify |
| Main User Roles | Administrator, Logistics Operator, Customer |

---

**RM Trace – Global Shipment Visibility & Tracking Platform**

Developed as an individual academic project for the Final Semester Examination (UAS).