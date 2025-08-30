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
    'Be_Part' => "Fii parte din calatoria noastra",
    'Policy' => "Confidentialitate",
    'Term' => "Termeni",
    'Cookies' => "Cookies",
    'App_Name_Form' => 'Numele aplicatiei',
    'App_Email_Form' => 'Email contact',
    'App_Link_Form' => 'URL aplicatie',
    'App_Name' => $appname,
    //'App_Email' => $appemail,
    //'App_Link' => $applink,
    'AllRightReserver' => 'Toate drepturile rezervate',
    'ContactUs' => 'Contacteaza-ne',

    //Register
    'One_Lower_Word_Only' => 'Numai un cuvant cu caractere mici',
    'Only_Letters_Allowed' => 'Numai caractere',

    //User
    'Language' => 'Limba',
    'One_Word' => 'Un cuvant, fara spatii!',
    'No_Space' => 'Fara spatii intre cuvinte!',

    //Index Page View
    'No_Entries_in_Table' => 'Nu sunt inregistrari in tabel',
    'Save' => "Salveaza",
    'Saved' => "Salvat",
    'Update' => "Actualizeaza",
    'Created_Successfully' => 'Inregistrarea s-a creat cu succes!',
    'Updated_Successfully' => 'Inregistrarea s-a editat cu succes!',
    'Deleted_Successfully' => 'Inregistrarea s-a sters cu succes!',
    'Delete' => 'Sterge',
    'Delete_Confirm' => 'Confirmati stergerea?',
    'Placeholder' => 'Alege o optiune...',
    'New_Placeholder' => 'Creeaza o noua optiune...',
    'Update_Denied' => 'Aceasta inregistrare nu poate fi actualizata!',
    'Delete_Denied' => 'Aceasta inregistrare nu poate fi stearsa!',
    'Car_Garage' => 'Masina',
    'View' => 'Vizualizeaza',
    'Create' => 'Adauga',
    'Edit' => 'Editeaza',
    'Enabled' => 'Activat',
    'Disabled' => 'Dezactivat',
    'Add_Car' => 'Adauga masina',
    'Total_Cars' => 'Total masini',
    'View_Cars' => 'Vizualizare masini',
    'Car_View' => 'Vezi',
    'Car_Edit' => 'Editeaza',
    'Car_Delete' => 'Sterge',
    'Car_Delete_Confirm' => 'Sunteti sigur(a) ca vreti sa stergeti? Aveti grija, toate inregistrarile (Servicii, Cheltuieli...) legate de aceasta masina vor fi sterse!',
    'Options' => 'Optiuni',
    'Car_Options' => 'Optiuni',
    'Symbol' => 'Simbol',
    'Currency' => 'Moneda',
    'Car_Registration' => 'Adaugare',
    'Car_Service' => 'Servicii',
    'Car_Expenses' => 'Cheltuieli',
    'Car_Shops' => 'Magazine',
    'Car_Locations' => 'Locatie',
    'Record_Copied' => "Inregistrarea a fost copiata!",
    'Copy' => "Copiaza",
    'Copy_Confirm' => "Confirma copierea",

    //General
    'Note' => 'Nota',

    //Menu
    'Settings' => 'Setari',
    'Forbiden_Page_Access_User' => 'Accesul interzis pe pagina. Contactati Admin.',

    //Dashboard
    'Menu' => 'Meniu',
    'hello_world' => 'Salut',
    'Welcome' => "Welcome!",
    'MyCar' => 'Masina',
    'Dashboard' => 'Pagina principala',
    'About_Us' => "Despre noi",
    'History' => "Istoric",
    'Offer' => "Ce oferim",
    'Contact' => "Contact",
    'Good_To_Know' => 'Informatii!',
    'Good_To_Know_Text' => 'Daca selectati [Persoana fizica] si nu aveti licenta veti putea adauga doar 1 auto. Daca aveti licenta si selectati [Persoana fizica], puteti adauga 3 auto, iar la [Companie] 9 auto. Pentru a putea adauga mai multe masini  pe site-ul nostru sau a achizitiona aplicatia si suportul instalarii ei pe serverele dumneavoastra, va rugam sa donati accesand butonul de la Menu specificand in nota procesului de plata o adresa de contact (ex. Email-ul folosit la procesul de inregistrare pe site...).',
    'Total_Paid_This_Month' => "Total cheltuieli luna aceasta",
    'No_Data' => "Nu sunt date",
    'Log_In' => "Logare",
    'Sign_Out' => 'Deconectare',
    'Submit' => 'Salveaza',
    'You_Bought_At' => 'Ai cumparat-o la',
    'Last_Service_At' => 'Ultimul service la',
    'Last_Expense_At' => 'Ultima cheltuiala la',

    //Profile
    'Profile' => 'Profilul meu',
    'MyProfile' => 'Profilul meu',
    'Profile_Information' => 'Informatii profil',
    'Profile_Update' => 'Actualizare profil',
    'Password_Information' => 'Informatii parola',
    'Update_Password' => "Actualizeaza parola",
    'Update_Password_Text' => "Asigurati-va ca contul dvs. foloseste o parola lunga, aleatorie, pentru a ramane in siguranta.",
    'Current_Password' => "Parola actuala",
    'New_Password' => "Noua parola",
    'Confirm_Password' => "Confirma parola",
    'Reset_Password' => "Reseteaza parola",
    'Account_Deletion_Information' => "Informatii stergere cont",
    'Delete_Account' => "Sterge contul",
    'Delete_Account_Text' => "Odata ce contul dvs. este sters, toate resursele si datele acestuia vor fi sterse definitiv. Inainte de a va sterge contul, va rugam sa descarcati orice date sau informatii pe care doriti sa le pastrati.",
    'Delete_Account_Password_Text' => "Odata ce contul dvs. este sters, toate resursele si datele acestuia vor fi sterse definitiv. Va rugam sa introduceti parola pentru a confirma ca doriti sa va stergeti definitiv contul.",
    'Delete_Account_Ask_Text' => "Sigur doriti sa va stergeti contul?",
    'Cancel' => "Anuleaza",

    //Registration and Login
    'Name' => "Nume",
    'User_State' => "Pozitie",
    'User_State_NC' => "Persoana fizica",
    'User_State_C' => "Companie",
    'User_Role' => "Rol utilizator",
    'User_Role_Admin' => "Admin",
    'User_Role_User' => "Utilizator",
    'Select' => "Selecteaza...",
    'Email' => "Email",
    'Password' => "Parola",
    'Remember_Me' => "Tine-ma minte",
    'Forgot_Your_Password' => "Ai uitat parola?",
    'Forgot_Your_Password_Text' => "Ati uitat parola? Nici o problema. Doar spuneti-ne adresa dvs. de e-mail si va vom trimite prin e-mail un link de resetare a parolei care va va permite sa alegeti una noua.",
    'Profile_Update_Text' => "Actualizati informatiile de profil si adresa de e-mail ale contului dvs.",
    'Email_Verification_Text' => 'Emailul este neverificat',
    'Email_Verification_Resend_Text' => 'Faceti clic aici pentru a retrimite e-mailul de verificare.',
    'Email_Verification_Send_Text' => 'Un nou link de verificare a fost trimis la adresa dvs. de e-mail.',
    'Email_Password_Reset_Link' => 'Trimite link-ul de resetare a parolei',
    'Email_Password_Reset_Link_Confirmation' => 'Un nou link de verificare a fost trimis la adresa dvs. de e-mail.',
    'Register' => "Inregistrare",
    'Already_Registered' => "Deja inregistrat?",

    //Car Garage
    'Car_Name' => 'Nume si model',
    'Car_Name_Placeholder' => 'Alegeti un model de masina...',
    'Car_Model' => 'Model',
    'Car_Year' => 'An fabricatie',
    'Car_VIN' => 'Serie sasiu (VIN)',
    'Car_Odometer' => 'Kilometraj',
    'Car_Odometer_Type' => 'UM Kilometraj',
    'Car_Odometer_Type_Short' => 'UM',
    'Car_Purchased_Date' => 'Data cumpararii',
    'Car_Purchased_Price' => 'Pret',
    'Car_Fuel_Type' => 'Tipul de combustibil',
    'Car_Fuel_Unit' => 'UM combustibil',
    'Car_Tank_Capacity' => 'Capacitate rezervor',
    'Car_Picture' => 'Foto masina (< 2MB extensie: jpg,jpeg,png)',
    'Car_Document' => 'Documente masina (< 1MB extensie: txt,pdf)',
    'Car_Image_Path' => 'Pozele masinii',
    'Car_Document_Path' => 'Documentele masinii',
    'Car_Note' => 'Alte detalii',
    'Car_Note_Short' => 'Alte detalii',
    'Car_Note_Placeholder' => 'Detalii despre masina...',
    'Car_Register_Allowed_Error' => 'Ai inregistrat deja numarul maxim de masini! Pentru Persoane Fizice si fara Licenta (1 masina), pentru Persoane Fizice si Licenta (4 masini) iar pentru Companii (C) si Licenta (8 masini)',
    'Car_Register_Successfully' => 'Masina a fost inregistrata cu succes!',
    'Car_Updated_Successfully' => 'Masina a fost actualizata cu succes!',
    'Make_Car_Default' => 'Implicit',
    'Make_Car_Default_Text' => 'Seteaza ca Implicit pentru a aparea in Pagina Principala.',
    'Made_Default' => 'Masina a fost setata ca Principala.',
    'Drag_Car_Text' => 'Trageti o masina in fata primei pentru a o face implicita',

    //Car Expense
    'Expenses' => 'Cheltuieli',
    'Car_Expense_Date' => 'Data',
    'Car_Expense_Location' => 'Locatie',
    'Car_Expense_Type' => 'Tipul cheltuielii',
    'Car_Expense_Type_Placeholder' => 'Alege un tip de cheltuieli...',
    'Car_Expense_Type' => 'Tipul cheltuielii',
    'Car_Expense_Type_Short' => 'Tip chelt.',
    'Car_Expense_Cost' => 'Total cost',
    //'Car_Expense_Type_Placeholder' => 'Piese de schimb, Taxe si Impozite, Asigurare, Altele...',
    'Car_Expense_Note' => 'Alte detalii',
    'Car_Expense_Register_Successfully' => 'Cheltuielile au fost inregistrate cu succes!',
    'Car_Expense_Updated_Successfully' => 'Cheltuielile au fost actualizate cu succes!',

    //Car Service
    'Services' => 'Servicii',
    'Car_Service_Shop_Name' => 'Magazin',
    'Car_Service_Date' => 'Data',
    'Car_Service_Location' => 'Locatie',
    'Car_Service_Type' => 'Tipul serviciului',
    'Car_Service_Type_Short' => 'Tipul',
    'Car_Service_Cost' => 'Total cost',
    'Car_Service_Type_Placeholder' => 'Spalare masina, Schimbat cauciucuri, Schimbat ulei, ALtele...',
    'Car_Service_Note' => 'Detalii',
    'Car_Service_Register_Successfully' => 'Serviciile au fost inregistrate cu succes!',
    'Car_Service_Updated_Successfully' => 'Serviciile au fost actualizate cu succes!',

    //Car Shop
    'Shops' => 'Magazine',
    'Car_Shop_Name' => 'Nume magazin',
    'Car_Shop_Name_Placeholder' => 'Alegeti un magazin...',
    'Car_Shop_View' => 'Vezi',
    'Car_Shop_Edit' => 'Editeaza',
    'Car_Shop_Register_Successfully' => 'Magazinul a fost inregistrate cu succes!',
    'Car_Shop_Updated_Successfully' => 'Magazinul a fost actualizate cu succes!',

    //Car Location
    'Locations' => 'Locatii',
    'Car_Location_Name' => 'Nume locatie',
    'Car_Location_Name_Placeholder' => 'Alegeti o locatie...',
    'Car_Location_View' => 'Vezi',
    'Car_Location_Edit' => 'Editeaza',
    'Car_Location_Register_Successfully' => 'Locatia a fost inregistrata cu succes!',
    'Car_Location_Updated_Successfully' => 'Locatia a fost actualizata cu succes!',

    //Odometer
    'Car_Odometer_Type' => 'UM Kilometraj',

    //FuelType
    'Car_Fuel_Type' => 'Tip combustibil',

    //FuelUnit
    'Car_Fuel_Unit' => 'UM combustibil',

    //Type
    'Types' => 'Tipuri',

    //Settings
    'Settings' => "Settings",
    'Settings_Create' => "Settings | Create",
    'Settings_Edit' => "Settings | Edit",
    'User' => 'Utilizator',
    'Users' => 'Utilizatori',
    'Role' => "Rol",
    'License' => "Licenta",
    'Status' => "Stare",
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
    'PayPal_Donation_Button_Status' => 'Arata butonul de PayPal Donatie',
    'Policy_Terms_Status' => 'Arata Confidentialitate si Termenii',
    'Registration_Form_Status' => 'Permite Inregistrarea',
    'Desc_Status' => 'Arata Descrierea',
    'Doc_Status' => 'Arata Documentatia',
    'Description' => 'Descriere',
    'Documentation' => 'Documentatie',

];