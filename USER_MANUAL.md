# FuelTracker System - User Manual

## Table of Contents
1. [Introduction](#introduction)
2. [Getting Started](#getting-started)
3. [User Roles](#user-roles)
4. [Dashboard](#dashboard)
5. [Fuel Trip Logs](#fuel-trip-logs)
6. [Vehicles](#vehicles)
7. [Drivers](#drivers)
8. [Purchase Orders](#purchase-orders)
9. [Motorpool Repairs](#motorpool-repairs)
10. [Departments](#departments)
11. [Users](#users)
12. [Exporting Reports](#exporting-reports)
13. [Troubleshooting](#troubleshooting)

---

## Introduction

**FuelTracker** is a comprehensive fuel tracking and management system designed for organizations to monitor vehicle fuel consumption, manage purchase orders, track vehicle repairs, and generate detailed reports. The system provides role-based access control to ensure data security and proper workflow management.

### Key Features
- Real-time fuel consumption tracking
- Purchase Order (PO) management with automatic deduction
- Vehicle and driver management
- Motorpool repair tracking
- Department-based access control
- Comprehensive PDF report generation
- Multi-fuel type support (Diesel and Gasoline)

---

## Getting Started

### Accessing the System
1. Open your web browser and navigate to the FuelTracker URL
2. Enter your **Email** and **Password**
3. Click **Login**
4. You will be redirected to the Dashboard upon successful login

### First-Time Login
- Contact your system administrator to obtain your login credentials
- You will be assigned a role that determines your access level and permissions

---

## User Roles

The system supports four distinct user roles, each with specific permissions:

### 1. **Admin**
- Full system access
- Can create and manage users
- Can view all departments' data
- Can manage departments, vehicles, purchase orders, and repairs
- Can view all fuel trip logs across all departments

### 2. **Accountant**
- Can approve/reject fuel trip logs
- Can view all purchase orders
- Can create vehicles
- Can view all fuel trip logs for reporting purposes
- Cannot create fuel trip logs

### 3. **Staff**
- Can create and edit their own fuel trip logs (pending status only)
- Can view only their department's data
- Can create drivers and purchase orders for their department
- Can view their department's vehicles, drivers, and purchase orders
- Cannot see other departments' trip logs (except CMO shared POs)

### 4. **Motorpool**
- Can create and manage motorpool repair records
- Can update repair statuses
- Can view all vehicles
- Limited access to other modules

---

## Dashboard

The Dashboard provides an overview of key system metrics and recent activities.

### Dashboard Features

#### Statistics Cards
- **Total Vehicles**: Displays the count of all registered vehicles in the system
- **Total Drivers**: Shows the number of registered drivers
- **Total Trip Logs**: Total number of fuel trip log entries
- **Pending Trips**: Number of trip logs awaiting approval

#### Recent Trips Table
- Displays the 5 most recent fuel trip log entries
- Shows key information: Trip Ticket #, Vehicle, Driver, Date, Fuel Type, Liters, Amount, and Status
- Click on any entry to view more details

### Access
- All authenticated users can access the Dashboard
- Data visibility is filtered based on user role:
  - **Staff**: Only sees their department's data
  - **Admin/Accountant**: Sees all data
  - **Motorpool**: Limited dashboard access

---

## Fuel Trip Logs

Fuel Trip Logs are the core feature of the system, tracking every fuel consumption event.

### Creating a Fuel Trip Log (Staff Only)

1. Navigate to **Fuel Trip Logs** from the main menu
2. Click the **"Add Fuel Trip Log"** button
3. Fill in the required information:

   **Basic Information:**
   - **Trip Ticket Number**: Unique identifier for the trip
   - **Delivery Receipt Number**: Receipt number from fuel station
   - **Purchase Order Allocation**: Select from available PO allocations
     - Only allocations with remaining liters are shown
     - Allocations are filtered by your department and CMO shared POs
   - **Vehicle**: Select the vehicle used
     - Vehicles under repair are disabled
     - Fuel type is automatically detected based on vehicle selection
   - **Driver**: Select the driver assigned to the trip
   - **Date Fueled**: Date when fuel was dispensed
   - **Time Departed**: Departure time
   - **Time Returned**: Return time (must be after departure)

   **Odometer Information (Optional):**
   - **Start Odometer**: Vehicle odometer reading at trip start
   - **End Odometer**: Vehicle odometer reading at trip end
   - **Distance**: Automatically calculated if both odometer readings are provided

   **Fuel Details:**
   - **Place Visited**: Destination or route taken
   - **Liters**: Amount of fuel consumed
     - Cannot exceed remaining liters in selected PO allocation
   - **Amount**: Automatically calculated (Liters × Price per Liter)
   - **Fuel Type**: Automatically set based on vehicle selection
     - For dual-fuel vehicles, you can select which fuel type was used

   **Additional:**
   - **Remarks**: Optional notes about the trip

4. Click **Submit** to create the log entry
5. The log will be created with **Pending** status, awaiting accountant approval

### Editing a Fuel Trip Log

- **Staff** can only edit their own **Pending** logs
- Navigate to the Fuel Trip Logs page
- Click **Edit** on a pending log entry
- Make necessary changes
- Click **Update** to save changes

### Viewing Fuel Trip Logs

- Use the status filter tabs (**Pending** or **Confirmed**) to view different log states
- Each log entry displays:
  - Trip Ticket Number
  - Delivery Receipt Number
  - Purchase Order Number
  - Date Fueled
  - Vehicle Information
  - Driver Information
  - Department
  - Time Used (Departure - Return)
  - Odometer Readings and Distance
  - Route/Destination
  - Fuel Consumption (Type, Liters, Amount)
  - Status Badge
  - Encoded By (User who created the log)

### Status Management

- **Pending**: Newly created logs awaiting accountant approval
- **Confirmed**: Approved logs that have deducted fuel from PO allocations
- **Cancelled**: Rejected logs (with remarks explaining rejection)

**Note**: Only **Accountants** can change log statuses.

### Vehicle and Driver Conflict Prevention

The system automatically prevents:
- **Vehicle Conflicts**: Same vehicle cannot be used at overlapping times on the same date
- **Driver Conflicts**: Same driver cannot be assigned to overlapping trips on the same date

---

## Vehicles

The Vehicles module manages all registered vehicles in the system.

### Viewing Vehicles

1. Navigate to **Vehicles** from the main menu
2. View the list of all vehicles with:
   - Vehicle Code
   - Brand and Model
   - Plate Number
   - Fuel Type(s) - Can be Diesel, Gasoline, or both
   - Vehicle Type
   - Department Assignment
   - Repair Status (if applicable)

### Creating a Vehicle (Accountant Only)

1. Click **"Add Vehicle"** button
2. Fill in vehicle details:

   **Required Information:**
   - **Brand**: Vehicle manufacturer
   - **Model**: Vehicle model name
   - **Plate Number**: License plate number (must be unique)
   - **OR Number**: Official Receipt number
   - **OR Date**: Date of OR issuance
   - **Serial Number**: Vehicle serial number
   - **Chassis Number**: Vehicle chassis number
   - **Engine Number**: Engine serial number
   - **Insurance Policy Number**: Insurance policy identifier
   - **Insurance Date**: Insurance policy date
   - **Fuel Types**: Select one or two fuel types
     - Check **Diesel** and/or **Gasoline**
     - Maximum of two fuel types per vehicle
     - At least one fuel type must be selected
   - **Vehicle Type**: e.g., Ambulance, SUV, Van
   - **Department**: Assign to a department (optional)

3. Click **"Add Vehicle"** to save

### Vehicle Features

- **Auto-generated Vehicle Code**: System automatically generates a unique code based on brand, model, and date
- **Dual Fuel Support**: Vehicles can support both Diesel and Gasoline
- **Repair Status Indicator**: Shows if vehicle is currently under repair or unserviceable
- **Department Assignment**: Vehicles can be assigned to specific departments

### Vehicle Restrictions

- Vehicles marked as "Under Repair" or "Unserviceable" cannot be selected when creating fuel trip logs
- These vehicles are still visible but disabled in dropdowns

---

## Drivers

The Drivers module manages all registered drivers in the system.

### Viewing Drivers

1. Navigate to **Drivers** from the main menu
2. View the list of all drivers with:
   - Driver Code
   - Name
   - Department Assignment
   - Contact Information (if available)

### Creating a Driver (Admin/Staff)

1. Click **"Add Driver"** button
2. Fill in driver information:
   - **Name**: Driver's full name
   - **Department**: Assign to a department
   - Additional contact information (if applicable)
3. Click **Submit** to save

**Note**: Staff can only create drivers for their own department.

---

## Purchase Orders

Purchase Orders (POs) manage fuel allocations and track fuel consumption.

### Understanding Purchase Orders

Each Purchase Order contains:
- **PO Number**: Unique identifier
- **PO Date**: Date of purchase order
- **Supplier**: Fuel supplier name
- **Department**: Assigned department (or CMO for shared POs)
- **Allocations**: One or two fuel type allocations (Diesel and/or Gasoline)
  - Each allocation has:
    - Fuel Type (Diesel or Gasoline)
    - Total Allocated Liters
    - Remaining Liters
    - Price per Liter

### Viewing Purchase Orders

1. Navigate to **Purchase Orders** from the main menu
2. View all accessible POs with:
   - PO Number
   - Supplier
   - Department
   - Visibility Status (CMO/Department Only)
   - Total Allocated Liters
   - Allocations breakdown showing:
     - Fuel Type
     - Total Liters
     - Remaining Liters
     - Price per Liter

**Visibility Rules:**
- **Staff**: Can see their department's POs + CMO shared POs
- **Admin/Accountant**: Can see all POs
- **CMO POs**: Automatically shared across all departments

### Creating a Purchase Order (Admin/Staff)

1. Click **"Add Purchase Order"** button
2. Fill in PO details:

   **Basic Information:**
   - **PO Number**: Unique purchase order number
   - **PO Date**: Date of purchase order
   - **Supplier**: Name of fuel supplier
   - **Department**: Select department
     - If CMO is selected, PO becomes automatically shareable
   - **Purpose**: Optional purpose description
   - **Category**: Optional category
   - **Remarks**: Optional notes

   **Fuel Allocations:**
   - Click **"Add Allocation"** to add fuel type allocations
   - For each allocation:
     - **Fuel Type**: Select Diesel or Gasoline
     - **Liters**: Total liters allocated
     - **Price per Liter**: Unit price
   - You can add up to 2 allocations (one Diesel, one Gasoline)
   - Each PO can only have one Diesel and one Gasoline allocation

3. Click **Submit** to create the PO

### Editing a Purchase Order (Admin/Staff)

1. Click **Edit** on an existing PO
2. Modify allocations or details as needed
3. Click **Update** to save changes

**Note**: Editing allocations may affect existing fuel trip logs. Use caution.

### PO Auto-Deduction

- When a fuel trip log is **confirmed** by an accountant:
  - The system automatically deducts liters from the corresponding PO allocation
  - The remaining liters are updated in real-time
- If a log is **cancelled**:
  - Previously deducted liters are restored to the allocation

### PO Visibility Rules

- **PO disappears from dropdowns** when:
  - Both Diesel AND Gasoline allocations reach 0 liters
- **Individual allocations disappear** when:
  - That specific fuel type allocation reaches 0 liters
- **Example**: If Diesel has 10L left but Gasoline is 0L:
  - PO still appears in lists
  - Only Diesel allocation is available for selection
  - Gasoline allocation is hidden

---

## Motorpool Repairs

The Motorpool Repairs module tracks vehicle maintenance and repair records.

### Viewing Motorpool Repairs

1. Navigate to **Motorpool Repairs** from the main menu
2. View all repair records with:
   - Repair ID
   - Vehicle Information
   - Fuel Type
   - Action Taken (description of repair work)
   - Date Received
   - Estimated Completion Date
   - Date of Release
   - Date & Time Encoded
   - Encoded By (User who created the record)
   - Status Badge

**Visibility Rules:**
- **Staff**: Can only see repairs for vehicles in their department
- **Motorpool/Admin**: Can see all repairs

### Creating a Repair Record (Motorpool/Admin)

1. Click **"Add Motorpool Repair"** button
2. Fill in repair details:

   **Required Information:**
   - **Vehicle**: Select vehicle
     - Vehicles already under repair are disabled (but still visible)
   - **Action Taken**: Description of repair work performed
   - **Date Received**: Date and time vehicle was received for repair
   - **Estimated Completion Date**: Expected completion date (optional)
     - Must be on or after date received

3. Click **Submit** to create the record
4. Status is automatically set to **"Under Repair"**

### Repair Statuses

- **Under Repair**: Vehicle is currently being repaired
- **Released**: Vehicle repair is complete and vehicle is back in service
- **Unserviceable**: Vehicle cannot be repaired and is permanently out of service

### Updating Repair Status (Motorpool/Admin)

1. Click **"Update Status"** button on a repair record
2. Select new status from dropdown
3. If changing to **Released**, enter **Date of Release**
4. Click **Update** to save

### Vehicle Restrictions

- Vehicles with status **"Under Repair"** or **"Unserviceable"**:
  - Cannot be selected when creating fuel trip logs
  - Are shown with **[Under Repair]** indicator in vehicle lists
  - Are disabled (grayed out) in dropdowns but still visible

---

## Departments

The Departments module manages organizational departments.

### Viewing Departments

1. Navigate to **Departments** from the main menu
2. View all departments with:
   - Department Code (auto-generated)
   - Department Name
   - Department Head Name
   - Admin Name

### Creating a Department (Admin Only)

1. Click **"Add Department"** button
2. Fill in department information:
   - **Name**: Department name
   - **Department Head Name**: Optional
   - **Admin Name**: Optional
3. Click **Submit** to save

**Note**: Department codes are automatically generated based on department name.

### Quick Add Department (From User Creation)

When creating a user, admins can quickly add a new department:
1. Click **"Create Department"** button next to department dropdown
2. A modal will open
3. Enter department name
4. Click **Create**
5. The new department will automatically appear in the dropdown

### Editing Departments (Admin Only)

1. Click **Edit** on a department
2. Modify information as needed
3. Click **Update** to save

---

## Users

The Users module manages system user accounts (Admin Only).

### Viewing Users

1. Navigate to **Users** from the main menu
2. View all users with:
   - Name
   - Email
   - Role
   - Assigned Department (if applicable)
   - Account creation date

### Creating a User (Admin Only)

1. Click **"Add User"** button
2. Fill in user information:

   **Required Information:**
   - **First Name**: User's first name
   - **Last Name**: User's last name
   - **Email**: Email address (must be unique)
   - **Password**: User password
   - **Confirm Password**: Re-enter password
   - **Role**: Select from:
     - Admin
     - Accountant
     - Staff
     - Motorpool
   - **Assigned Department**: Required for Staff role, optional for others

3. **Quick Add Department**: If department doesn't exist, click **"Create Department"** button to add it on the fly
4. Click **Submit** to create the user account

### Role Requirements

- **Staff**: Must have an assigned department
- **Motorpool**: Does not require a department
- **Admin/Accountant**: Department is optional

---

## Exporting Reports

The system provides comprehensive PDF export functionality for fuel trip logs.

### Export Options

#### 1. Export All Logs
- Exports all logs based on current status filter (Pending/Confirmed)
- Includes all accessible logs based on user role

#### 2. Export by Date Range
1. Navigate to **Fuel Trip Logs**
2. Select status filter (Pending/Confirmed)
3. Click **"Export by Date"** button
4. Enter **Start Date** and **End Date**
5. Click **Export** to generate PDF

#### 3. Export by Purchase Order
1. Navigate to **Fuel Trip Logs**
2. Select status filter
3. Use PO filter dropdown to select a specific Purchase Order
4. Click **Export** to generate PDF for that PO only

#### 4. Export Selected Logs
1. Check the boxes next to specific log entries
2. Click **"Export Selected"** button
3. PDF will include only selected entries

### PDF Report Contents

The exported PDF includes:

**Header Information:**
- Report title
- Department name (if applicable)
- Generation date and time

**Detailed Logs Table:**
- Trip Ticket Number
- Delivery Receipt Number
- Purchase Order Number
- Date Fueled
- Vehicle Information
- Driver Information
- Department
- Time Used
- Odometer Readings (Start → End)
- Distance (km)
- Route/Destination
- Fuel Consumption
  - For pending logs: Shows "Subject for Approval"
  - For confirmed logs: Shows fuel type, liters, and amount

**Summary Section:**
For each Purchase Order and Fuel Type combination:
- **Original PO Allocation**: Initial liters allocated
- **Previous Balance**: Balance before the selected date range
- **Current Consumption**: Liters consumed in the selected period
- **Final Remaining Balance**: Remaining liters after consumption

**Overall Totals:**
- **Gasoline Total**: Total liters and amount for all gasoline consumption
- **Diesel Total**: Total liters and amount for all diesel consumption

### Empty Data Handling

If no data matches the export criteria, the PDF will display:
- "No fuel trip logs found for the selected criteria"
- This ensures users receive a document even when filters return no results

---

## Troubleshooting

### Common Issues and Solutions

#### 1. "CSRF token mismatch" Error
**Solution**: Refresh the page and try again. The system includes CSRF protection for security.

#### 2. Cannot Select Vehicle in Fuel Trip Log
**Possible Causes:**
- Vehicle is under repair or unserviceable
- Vehicle belongs to another department (Staff users)

**Solution**: 
- Check vehicle repair status in Motorpool Repairs
- Contact admin if you need access to other departments' vehicles

#### 3. Purchase Order Not Appearing in Dropdown
**Possible Causes:**
- All fuel type allocations are at 0 liters
- PO belongs to another department (Staff users)
- PO is not a CMO shared PO

**Solution**:
- Check PO remaining liters in Purchase Orders page
- Contact admin if you need access to other departments' POs

#### 4. Cannot Edit Fuel Trip Log
**Possible Causes:**
- Log is not in "Pending" status
- Log was created by another user (Staff users)
- User role doesn't have edit permissions

**Solution**:
- Only pending logs created by you can be edited (Staff)
- Contact accountant to change log status if needed

#### 5. Fuel Type Mismatch Error
**Possible Causes:**
- Selected vehicle fuel type doesn't match PO allocation fuel type
- Dual-fuel vehicle fuel type selection doesn't match PO

**Solution**:
- Ensure vehicle fuel type matches the selected PO allocation
- For dual-fuel vehicles, select the correct fuel type that matches the PO

#### 6. Vehicle/Driver Conflict Error
**Possible Causes:**
- Same vehicle/driver is scheduled for overlapping times on the same date

**Solution**:
- Check existing trip logs for the selected date
- Adjust departure/return times to avoid conflicts

#### 7. Exceeded Remaining Liters Error
**Possible Causes:**
- Requested liters exceed available liters in PO allocation

**Solution**:
- Check PO allocation remaining liters
- Reduce requested liters or select a different PO allocation

### Getting Help

If you encounter issues not covered here:
1. Contact your system administrator
2. Check your user role and permissions
3. Verify you have access to the required departments/resources
4. Review the specific error message for guidance

---

## Best Practices

### For Staff Users
- Always verify vehicle and driver availability before creating trip logs
- Double-check fuel type matches between vehicle and PO allocation
- Enter accurate odometer readings for better tracking
- Review all information before submitting trip logs

### For Accountants
- Review trip logs carefully before confirming
- Check PO allocations to ensure sufficient fuel is available
- Add clear remarks when cancelling logs
- Export reports regularly for record-keeping

### For Motorpool Users
- Update repair statuses promptly
- Set realistic estimated completion dates
- Mark vehicles as "Unserviceable" when appropriate
- Keep action taken descriptions clear and detailed

### For Admins
- Regularly review user accounts and permissions
- Monitor PO allocations and create new POs as needed
- Keep department information up to date
- Review system reports for anomalies

---

## System Requirements

- Modern web browser (Chrome, Firefox, Edge, Safari)
- Internet connection
- Valid user account with appropriate role
- JavaScript enabled

---

**Document Version**: 1.0  
**Last Updated**: 2025  
**System**: FuelTracker

