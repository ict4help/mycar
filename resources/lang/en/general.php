<?php
use App\Models\Setting;

$appname = Setting::orderBy('id', 'desc')->value('app_name');
//$appemail = Setting::orderBy('id', 'desc')->value('app_email');
//$applink = Setting::orderBy('id', 'desc')->value('app_link');
//echo $appnamedb1;
/*return [
    'appnamedb' => $appnamedb1
];*/

return [

    //Welcome
    'Home' => 'Home',
    'Be_Part' => "Be part of our jurney",
    'Policy' => "Policy",
    'Term' => "Terms",
    'Cookies' => "Cookies",
    'App_Name_Form' => 'Application Name',
    'App_Email_Form' => 'Email contact',
    'App_Link_Form' => 'Application Link',
    'App_Name' => $appname,
    //'App_Email' => $appemail,
    //'App_Link' => $applink,
    'AllRightReserver' => 'All rights reserved',
    'ContactUs' => 'Contact us',

    //Register
    'One_Lower_Word_Only' => 'One lowercase word only',
    'Only_Letters_Allowed' => 'Only letters allowed',

    //User
    'Language' => 'Language',
    'One_Word' => 'Please enter only one word!',
    'No_Space' => 'No space between words!',

    //Index Page View
    'No_Entries_in_Table' => 'No entries in table',
    'Save' => "Save",
    'Saved' => "Saved",
    'Update' => "Update",
    'Created_Successfully' => 'The Record was created with success!',
    'Updated_Successfully' => 'The Record was updated with success!',
    'Deleted_Successfully' => 'The Record was deleted with success!',
    'Delete' => 'Delete',
    'Delete_Confirm' => 'Are you sure?',
    'Placeholder' => 'Select an option...',
    'New_Placeholder' => 'Create new option...',
    'Update_Denied' => 'This Record cannot be Updated!',
    'Delete_Denied' => 'This Record cannot be Deleted!',
    'Car_Garage' => 'Car',
    'View' => 'View',
    'Create' => 'Create',
    'Edit' => 'Edit',
    'Enabled' => 'Enabled',
    'Disabled' => 'Disabled',
    'Add_Car' => 'Add Car',
    'Total_Cars' => 'Total Cars',
    'View_Cars' => 'View Cars',
    'Car_View' => 'View',
    'Car_Edit' => 'Edit',
    'Car_Delete' => 'Delete',
    'Car_Delete_Confirm' => 'Are you sure? Be aware, all records (Expenses, Services...) related to this car will be deleted too!',
    'Options' => 'Options',
    'Car_Options' => 'Options',
    'Symbol' => 'Symbol',
    'Currency' => 'Currency',
    'Car_Registration' => 'Register',
    'Car_Service' => 'Services',
    'Car_Expenses' => 'Expenses',
    'Car_Shops' => 'Shops',
    'Car_Locations' => 'Locations',
    'Record_Copied' => "Record Copied!",
    'Copy' => "Copy",
    'Copy_Confirm' => "Copy Confirm",

    //General
    'Note' => 'Note',

    //Menu
    'Forbiden_Page_Access_User' => 'Forbiden access on this page. Contact Admin.',

    //Dashboard
    'Menu' => 'Menu',
    'hello_world' => 'Hello World',
    'Welcome' => "Welcome!",
    'MyCar' => 'MyCar',
    'Dashboard' => 'Dashboard',
    'About_Us' => "About Us",
    'History' => "History",
    'Offer' => "Offer",
    'Contact' => "Contact",
    'Good_To_Know' => 'Good to know!',
    'Good_To_Know_Text' => 'If you select [Non Company] and no license you will be able to add only 1 car. If you got license then you can add 4 cars. For [Company] only with license you add 8 cars. Please donate by accessing the Menu button, specifying in the note of the payment process a contact address (e.g. The email used in the Register process on the site...).',
    'Total_Paid_This_Month' => "Total paid this month",
    'No_Data' => "No Data",
    'Log_In' => "Log in",
    'Sign_Out' => 'Sign Out',
    'Submit' => 'Save',
    'You_Bought_At' => 'You Bought At',
    'Last_Service_At' => 'Last Service At',
    'Last_Expense_At' => 'Last Expense At',

    //Profile
    'Profile' => 'Profile',
    'MyProfile' => 'MyProfile',
    'Profile_Information' => 'Profile Information',
    'Profile_Update' => 'Update Profile',
    'Profile_Update_Text' => "Update your account's profile information and email address.",
    'Password_Information' => 'Password Information',
    'Update_Password' => "Update Password",
    'Update_Password_Text' => "Ensure your account is using a long, random password to stay secure.",
    'Current_Password' => "Current Password",
    'New_Password' => "New Password",
    'Confirm_Password' => "Confirm Password",
    'Reset_Password' => "Reset Password",
    'Account_Deletion_Information' => "Account Deletion Information",
    'Delete_Account' => "Delete Account",
    'Delete_Account_Text' => "Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.",
    'Delete_Account_Password_Text' => "Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.",
    'Delete_Account_Ask_Text' => "Are you sure you want to delete your account? Be aware, all records related to this account will be deleted too!",
    'Cancel' => "Cancel",

    //Registration and Login
    'Name' => "Name",
    'User_State' => "User State",
    'User_State_NC' => "Non Company",
    'User_State_C' => "Company",
    'User_Role' => "User Role",
    'User_Role_Admin' => "Admin",
    'User_Role_User' => "User",
    'Select' => "Select an option...",
    'Email' => "Email",
    'Password' => "Password",
    'Remember_Me' => "Remember Me",
    'Forgot_Your_Password' => "Forgot your password?",
    'Forgot_Your_Password_Text' => "Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.",
    'Email_Verification_Text' => 'Your email address is unverified.',
    'Email_Verification_Resend_Text' => 'Click here to re-send the verification email.',
    'Email_Verification_Send_Text' => 'A new verification link has been sent to your email address.',
    'Email_Password_Reset_Link' => 'Email Password Reset Link',
    'Email_Password_Reset_Link_Confirmation' => 'A new verification link has been sent to your email address.',
    'Register' => "Register",
    'Already_Registered' => "Already registered?",

    //Car Garage
    'Car_Name' => 'Name and Model',
    'Car_Name_Placeholder' => 'Please select a car model...',
    'Car_Model' => 'Model',
    'Car_Year' => 'Year',
    'Car_VIN' => 'VIN',
    'Car_Odometer' => 'Odometer',
    'Car_Odometer_Type' => 'Odometer Type',
    'Car_Odometer_Type_Short' => 'Type',
    'Car_Purchased_Date' => 'Purchased Date',
    'Car_Purchased_Price' => 'Purchased Price',
    'Car_Fuel_Type' => 'Fuel Type',
    'Car_Fuel_Unit' => 'Fuel Unit',
    'Car_Tank_Capacity' => 'Tank Capacity',
    'Car_Picture' => 'Car Picture (< 2MB extension allowed: jpg,jpeg,png)',
    'Car_Document' => 'Car Document (< 1MB extension allowed: txt,pdf)',
    'Car_Image_Path' => 'Car Images',
    'Car_Document_Path' => 'Car Documents',
    'Car_Note' => 'Car Note',
    'Car_Note_Short' => 'Car Note',
    'Car_Note_Placeholder' => 'Details about car...',
    'Car_Register_Allowed_Error' => 'You reached the maximum car allowed! For Non-Company & No License (1 car), for Non-Company & License (4 cars) and for Company & License (8 cars)',
    'Car_Register_Successfully' => 'The Car was successfully registered!',
    'Car_Updated_Successfully' => 'The Car was updated with success!',
    'Make_Car_Default' => 'Make Default',
    'Make_Car_Default_Text' => 'Make Default & Show in Dashboard as Main Car',
    'Made_Default' => 'Made the Car as Default',
    'Drag_Car_Text' => 'Drag a car in front of the first one to make it default',

    //Car Expense
    'Expenses' => 'Expenses',
    'Car_Expense_Date' => 'Receipt Date',
    'Car_Expense_Location' => 'Shop Location',
    'Car_Expense_Type' => 'Expense Type',
    'Car_Expense_Type_Short' => 'Exp. Type',
    'Car_Expense_Type_Placeholder' => 'Please select an expenses type...',
    'Car_Expense_Cost' => 'Expense Cost',
    //'Car_Expense_Type_Placeholder' => 'Spare Parts, Taxes, Insurance, Other...',
    'Car_Expense_Note' => 'Expenses Note',
    'Car_Expense_Register_Successfully' => 'The Expenses were successfully registered!',
    'Car_Expense_Updated_Successfully' => 'The Expenses were successfully updated!',

    //Car Service
    'Services' => 'Services',
    'Car_Service_Shop_Name' => 'Shop',
    'Car_Service_Date' => 'Receipt Date',
    'Car_Service_Location' => 'Location',
    'Car_Service_Type' => 'Service Type',
    'Car_Service_Type_Short' => 'Type',
    'Car_Service_Cost' => 'Cost',
    'Car_Service_Type_Placeholder' => 'Spare Parts, Taxes, Insurance...',
    'Car_Service_Note' => 'Note',
    'Car_Service_Register_Successfully' => 'The Service was successfully registered!',
    'Car_Service_Updated_Successfully' => 'The Service was successfully updated!',

    //Car Shop
    'Shops' => 'Shops',
    'Car_Shop_Name' => 'Shop Name',
    'Car_Shop_Name_Placeholder' => 'Select a shop...',
    'Car_Shop_View' => 'View',
    'Car_Shop_Edit' => 'Edit',
    'Car_Shop_Register_Successfully' => 'The Shop was successfully registered!',
    'Car_Shop_Updated_Successfully' => 'The Shop was successfully updated!',

    //Car Location
    'Locations' => 'Locations',
    'Car_Location_Name' => 'Location Name',
    'Car_Location_Name_Placeholder' => 'Select a location...',
    'Car_Location_View' => 'View',
    'Car_Location_Edit' => 'Edit',
    'Car_Location_Register_Successfully' => 'The Location was successfully registered!',
    'Car_Location_Updated_Successfully' => 'The Location was successfully updated!',

    //Odometer
    'Car_Odometer_Type' => 'Odometer Type',

    //FuelType
    'Car_Fuel_Type' => 'Fuel Type',

    //FuelUnit
    'Car_Fuel_Unit' => 'Fuel Unit',

    //Type
    'Types' => 'Types',

    //Settings
    'Settings' => "Settings",
    'Settings_Create' => "Settings | Create",
    'Settings_Edit' => "Settings | Edit",
    'User' => 'User',
    'Users' => 'Users',
    'Role' => "Rol",
    'License' => "License",
    'Status' => "Status",
    'Logo' => "Logo",
    'Favicon' => "Favicon",
    'Upload' => "Upload",
    'App_Name_Placeholder' => "Application Name here...",
    'Recaptcha' => "Google reCaptcha",
    'Recaptcha_Site_Key' => "Site Key",
    'Recaptcha_Site_Key_Placeholder' => "reCaptcha Site Key here...",
    'Recaptcha_Secret_Key' => "Secret Key",
    'Recaptcha_Secret_Key_Placeholder' => "reCaptcha Secret Key here...",
    'Google_Analytic' => "Google Analytic",
    'Google_Analytic_Code' => "Analytic Code",
    'Google_Analytic_Code_Placeholder' => '<!-- Google tag (gtag.js) --><script async src="https://www.googletagmanager.com/gtag/js?id=your_ID_here"></script>...',
    'Google_Analytic_Status' => "Analytic Status",
    'App_Maintenance' => "App Maintenance",
    'App_Maintenance_Mode' => "Maintenance Mode",
    'PayPal_Donation_Button_Status' => 'Show PayPal Donation Button',
    'Policy_Terms_Status' => 'Show Policy Terms',
    'Registration_Form_Status' => 'Allow Registration',
    'Desc_Status' => 'Show Description',
    'Doc_Status' => 'Show Documentation',
    'Description' => 'Description',
    'Documentation' => 'Documentation',

];