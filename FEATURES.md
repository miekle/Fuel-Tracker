# FuelTracker System - Features Overview

## System Overview

FuelTracker is a comprehensive fuel tracking and management system designed to streamline fuel consumption monitoring, purchase order management, vehicle maintenance tracking, and reporting for organizations with multiple departments and vehicle fleets.

---

## Core Modules and Features

### 1. Dashboard

**Purpose**: Provides a centralized overview of system metrics and recent activities.

**Key Features**:
- **Real-time Statistics**:
  - Total Vehicles count
  - Total Drivers count
  - Total Trip Logs count
  - Pending Trips count (awaiting approval)
- **Recent Activity Feed**:
  - Displays 5 most recent fuel trip log entries
  - Shows key information at a glance: Trip Ticket #, Vehicle, Driver, Date, Fuel Type, Liters, Amount, Status
- **Role-based Data Filtering**:
  - Staff users see only their department's data
  - Admin/Accountant users see all data
  - Motorpool users have limited dashboard access

**Function**: Serves as the entry point for all users, providing quick insights into system activity and pending tasks.

---

### 2. Fuel Trip Logs

**Purpose**: Core module for tracking every fuel consumption event, from trip creation to approval and reporting.

**Key Features**:

#### Trip Log Creation
- **Comprehensive Trip Information**:
  - Trip Ticket Number (unique identifier)
  - Delivery Receipt Number
  - Purchase Order Allocation selection (with remaining liters display)
  - Vehicle selection (with automatic fuel type detection)
  - Driver assignment
  - Date and time tracking (departure and return)
  - Odometer readings (start and end) with automatic distance calculation
  - Route/Destination tracking
  - Fuel consumption details (liters, amount, fuel type)
  - Optional remarks

- **Smart Vehicle Selection**:
  - Automatic fuel type detection based on vehicle
  - Support for dual-fuel vehicles (Diesel + Gasoline)
  - Automatic locking of fuel type for single-fuel vehicles
  - Disabled selection for vehicles under repair or unserviceable
  - Visual indicators for vehicle status

- **Purchase Order Integration**:
  - Real-time remaining liters display
  - Price per liter auto-calculation
  - Automatic amount calculation (liters × price)
  - Filtered PO allocations based on department and availability
  - Warning system for fuel type mismatches

- **Conflict Prevention**:
  - Vehicle scheduling conflict detection (prevents overlapping trips)
  - Driver scheduling conflict detection
  - Real-time validation before submission

#### Status Management
- **Three Status States**:
  - **Pending**: Newly created logs awaiting accountant approval
  - **Confirmed**: Approved logs that trigger PO deduction
  - **Cancelled**: Rejected logs with remarks

- **Workflow**:
  - Staff creates logs with "Pending" status
  - Accountants review and approve/reject
  - Confirmed logs automatically deduct from PO allocations
  - Cancelled logs restore PO allocation liters

#### Editing Capabilities
- Staff can edit their own pending logs
- Automatic recalculation of amounts
- PO allocation validation on updates

#### Viewing and Filtering
- Status-based filtering (Pending/Confirmed)
- Comprehensive log details display
- Department-based visibility (Staff see only their department's logs)
- CMO PO usage tracking (logs visible only to creating department)

**Function**: Tracks all fuel consumption events, manages approval workflow, and maintains detailed records for reporting and auditing purposes.

---

### 3. Vehicles

**Purpose**: Manages the complete vehicle fleet database with detailed information and status tracking.

**Key Features**:

#### Vehicle Registration
- **Comprehensive Vehicle Information**:
  - Auto-generated Vehicle Code (based on brand, model, date)
  - Brand and Model
  - Plate Number (unique)
  - Official Receipt (OR) details
  - Serial, Chassis, and Engine numbers
  - Insurance information
  - Vehicle Type classification
  - Department assignment

#### Dual Fuel Type Support
- **Flexible Fuel Configuration**:
  - Vehicles can support **one or two fuel types**
  - Checkbox selection for Diesel and/or Gasoline
  - Maximum of two fuel types per vehicle
  - Automatic fuel type display in vehicle lists

#### Status Tracking
- **Repair Status Integration**:
  - Real-time repair status display
  - Visual indicators for "Under Repair" or "Unserviceable" vehicles
  - Automatic disabling in trip log creation when under repair
  - Status badges in vehicle listings

#### Vehicle Management
- **Viewing**: All users can view vehicle lists
- **Creation**: Accountant role required
- **Department Assignment**: Vehicles can be assigned to specific departments
- **Fuel Type Display**: Shows all supported fuel types for each vehicle

**Function**: Maintains complete vehicle inventory, supports dual-fuel configurations, and integrates with repair tracking to prevent usage of unavailable vehicles.

---

### 4. Drivers

**Purpose**: Manages driver database and assignments.

**Key Features**:
- **Driver Registration**:
  - Auto-generated Driver Code
  - Full name
  - Department assignment
  - Contact information (optional)

- **Department-based Management**:
  - Staff can create drivers for their own department
  - Admin can create drivers for any department
  - Department filtering in driver lists

- **Trip Log Integration**:
  - Drivers are assigned to fuel trip logs
  - Conflict detection prevents driver double-booking
  - Driver information displayed in all trip logs

**Function**: Maintains driver database, ensures proper assignment to trips, and prevents scheduling conflicts.

---

### 5. Purchase Orders

**Purpose**: Manages fuel allocations, tracks consumption, and maintains running balances for fuel inventory.

**Key Features**:

#### Purchase Order Structure
- **Basic Information**:
  - Unique PO Number
  - PO Date
  - Supplier information
  - Department assignment
  - Purpose, Category, Remarks (optional)

#### Multi-Fuel Type Allocations
- **Flexible Allocation System**:
  - Each PO can contain **one or two fuel type allocations**
  - One Diesel allocation (maximum)
  - One Gasoline allocation (maximum)
  - Each allocation has:
    - Fuel Type (Diesel or Gasoline)
    - Total Allocated Liters
    - Remaining Liters (auto-updated)
    - Price per Liter

#### Running Balance Management
- **Automatic Deduction**:
  - When trip logs are confirmed, liters are automatically deducted
  - Remaining liters updated in real-time
  - Restoration of liters when logs are cancelled

- **Balance Tracking**:
  - Original allocation (initial liters)
  - Remaining balance (current available liters)
  - Price per liter (for cost calculation)
  - Total amount calculation

#### Department and Visibility Rules
- **Department-specific POs**:
  - Each PO belongs to a department
  - Only that department's staff can see and use the PO
  - Other departments cannot see remaining liters

- **CMO Shared POs**:
  - POs assigned to CMO department are automatically shared
  - All departments can view and use CMO POs
  - Usage still counts under CMO for reporting
  - Trip logs using CMO POs are visible only to the creating department

- **Role-based Access**:
  - Staff: See their department's POs + CMO shared POs
  - Admin/Accountant: See all POs

#### Auto-Hiding Logic
- **PO Disappears** when:
  - Both Diesel AND Gasoline allocations reach 0 liters
- **Individual Allocation Disappears** when:
  - That specific fuel type reaches 0 liters
- **Example**: If Diesel has 10L but Gasoline is 0L:
  - PO still appears in lists
  - Only Diesel allocation is selectable
  - Gasoline allocation is hidden

#### PO Management
- **Creation**: Admin/Staff can create POs
- **Editing**: Admin/Staff can modify PO allocations
- **Deletion**: Admin only
- **Viewing**: All users see accessible POs based on role

**Function**: Manages fuel inventory through purchase orders, tracks consumption automatically, enforces department-based access control, and maintains accurate running balances for both fuel types.

---

### 6. Motorpool Repairs

**Purpose**: Tracks vehicle maintenance, repairs, and service status to ensure vehicle availability and prevent usage of unavailable vehicles.

**Key Features**:

#### Repair Record Management
- **Comprehensive Repair Information**:
  - Vehicle selection (with repair status indicators)
  - Action Taken (description of repair work)
  - Date Received (with AM/PM time)
  - Estimated Completion Date
  - Date of Release (when vehicle is back in service)
  - Date & Time Encoded (automatic timestamp)
  - Encoded By (user who created the record)

#### Status Management
- **Three Status Types**:
  - **Under Repair**: Vehicle is currently being serviced
  - **Released**: Repair complete, vehicle back in service
  - **Unserviceable**: Vehicle permanently out of service

- **Status Workflow**:
  - New repairs default to "Under Repair"
  - Motorpool/Admin can update status
  - Date of Release required when changing to "Released"

#### Vehicle Integration
- **Automatic Vehicle Blocking**:
  - Vehicles under repair cannot be selected for fuel trip logs
  - Vehicles are disabled (grayed out) but still visible in dropdowns
  - Visual indicators show "[Under Repair]" in vehicle lists
  - Repair status displayed in vehicle index

#### Department-based Visibility
- **Staff Users**: Can only see repairs for vehicles in their department
- **Motorpool/Admin**: Can see all repairs across all departments

#### Repair Tracking
- **Latest Repair Detection**: System tracks the most recent repair for each vehicle
- **Status Badges**: Visual indicators for repair status
- **Historical Records**: All repair records are maintained for audit purposes

**Function**: Ensures vehicle availability tracking, prevents usage of vehicles under maintenance, maintains repair history, and provides status visibility across the organization.

---

### 7. Departments

**Purpose**: Manages organizational structure and department information.

**Key Features**:
- **Department Management**:
  - Auto-generated Department Code (based on department name)
  - Department Name
  - Department Head Name (optional)
  - Admin Name (optional)

- **Quick Creation**:
  - Standard creation form (Admin only)
  - Quick Add modal from User creation form
  - AJAX-based instant addition to dropdowns

- **Department Assignment**:
  - Users assigned to departments
  - Vehicles assigned to departments
  - Drivers assigned to departments
  - Purchase Orders assigned to departments

- **Access Control**:
  - Department codes used for filtering data
  - CMO department has special shared PO privileges
  - Staff users restricted to their department's data

**Function**: Organizes the system by organizational structure, enables department-based access control, and supports quick department creation during user setup.

---

### 8. Users

**Purpose**: Manages system user accounts and role-based access control.

**Key Features**:

#### User Account Management
- **User Information**:
  - First Name and Last Name
  - Email (unique identifier)
  - Password (hashed and secure)
  - Role assignment
  - Department assignment (role-dependent)

#### Role System
- **Four User Roles**:
  1. **Admin**: Full system access, user management, all data visibility
  2. **Accountant**: Approval authority, all PO visibility, vehicle creation, reporting access
  3. **Staff**: Trip log creation, department-specific data access, driver/PO creation for own department
  4. **Motorpool**: Repair record management, vehicle viewing, limited other access

#### Role Requirements
- **Staff**: Must have assigned department
- **Motorpool**: No department required
- **Admin/Accountant**: Department optional

#### Quick Department Creation
- **Inline Department Addition**:
  - "Create Department" button in user creation form
  - Modal-based quick add functionality
  - AJAX integration for seamless workflow
  - New department instantly available in dropdown

#### User Management
- **Creation**: Admin only
- **Viewing**: Admin can see all users
- **Role-based Permissions**: Each role has specific system access

**Function**: Manages user authentication, enforces role-based access control, and provides quick department creation to streamline user onboarding.

---

## Additional System Features

### 9. Export and Reporting

**Purpose**: Generate comprehensive PDF reports for fuel consumption, auditing, and record-keeping.

**Key Features**:

#### Export Options
- **Export All**: Export all logs based on current status filter
- **Export by Date Range**: Filter logs by specific date range
- **Export by Purchase Order**: Filter logs by specific PO number
- **Export Selected**: Export only selected log entries

#### PDF Report Contents
- **Header Information**: Report title, department, generation date/time
- **Detailed Logs Table**: Complete trip information
- **Summary by PO/Fuel Type**:
  - Original PO Allocation
  - Previous Balance
  - Current Consumption
  - Final Remaining Balance
- **Overall Totals**: Gasoline and Diesel totals (liters and amounts)
- **Pending Log Handling**: Shows "Subject for Approval" for pending entries
- **Empty Data Handling**: Displays message when no data matches criteria

**Function**: Provides comprehensive reporting capabilities for auditing, record-keeping, and analysis of fuel consumption patterns.

---

### 10. Security and Access Control

**Key Features**:
- **Role-based Access Control (RBAC)**: Four distinct roles with specific permissions
- **Department-based Data Filtering**: Staff users see only their department's data
- **CSRF Protection**: All forms protected against cross-site request forgery
- **Password Security**: Passwords are hashed using secure algorithms
- **Session Management**: Secure user sessions with logout functionality
- **Data Validation**: Comprehensive server-side and client-side validation

---

### 11. Data Validation and Error Prevention

**Key Features**:
- **Real-time Validation**: Immediate feedback on form inputs
- **Conflict Detection**: Prevents vehicle and driver scheduling conflicts
- **Fuel Type Matching**: Ensures vehicle fuel type matches PO allocation
- **Liters Validation**: Prevents exceeding available PO allocation liters
- **Date/Time Validation**: Ensures logical date and time sequences
- **Unique Constraints**: Prevents duplicate entries (plate numbers, PO numbers, etc.)

---

### 12. User Interface Features

**Key Features**:
- **Responsive Design**: Works on desktop and tablet devices
- **Modern UI**: Clean, professional interface with Bootstrap styling
- **Visual Indicators**: Status badges, color-coded information
- **Auto-calculation**: Automatic amount and distance calculations
- **Dynamic Forms**: JavaScript-enhanced forms with real-time updates
- **Modal Dialogs**: Quick actions without page reloads
- **Toast Notifications**: Success and error messages
- **Empty State Handling**: Helpful messages when no data is available

---

## System Workflows

### Fuel Consumption Workflow
1. Staff creates fuel trip log with pending status
2. System validates vehicle availability, PO allocation, and conflicts
3. Accountant reviews and approves/rejects
4. Upon confirmation, PO allocation is automatically deducted
5. Log becomes part of reporting data

### Purchase Order Workflow
1. Admin/Staff creates PO with fuel allocations
2. PO becomes available for fuel trip log creation
3. As trip logs are confirmed, allocations are deducted
4. PO disappears when all fuel types reach zero
5. Individual allocations disappear when that fuel type reaches zero

### Vehicle Repair Workflow
1. Motorpool creates repair record
2. Vehicle status changes to "Under Repair"
3. Vehicle becomes unavailable for trip logs
4. Motorpool updates status when repair is complete
5. Vehicle becomes available again (or marked as Unserviceable)

---

## Technical Features

- **Laravel Framework**: Modern PHP framework for robust backend
- **SQLite Database**: Lightweight database solution
- **PDF Generation**: DomPDF for comprehensive report generation
- **Role Management**: Spatie Laravel Permission package
- **Date/Time Handling**: Carbon library for date manipulation
- **AJAX Integration**: Seamless form submissions without page reloads
- **CSRF Protection**: Built-in Laravel security features

---

## Summary

FuelTracker is a comprehensive solution that:
- ✅ Tracks fuel consumption with detailed trip logs
- ✅ Manages purchase orders with automatic deduction
- ✅ Supports dual-fuel vehicles (Diesel and Gasoline)
- ✅ Tracks vehicle maintenance and repairs
- ✅ Enforces department-based access control
- ✅ Provides role-based user management
- ✅ Generates comprehensive PDF reports
- ✅ Prevents data conflicts and errors
- ✅ Maintains accurate running balances
- ✅ Supports CMO shared purchase orders
- ✅ Integrates all modules seamlessly

The system is designed for organizations that need to track fuel consumption across multiple departments while maintaining proper access control, approval workflows, and comprehensive reporting capabilities.

---

**Document Version**: 1.0  
**Last Updated**: 2025  
**System**: FuelTracker

