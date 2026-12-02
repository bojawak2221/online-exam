EDGETCHORA ONLINE EXAM SYSTEM
==============================

FEATURES
--------
- Student registration and a 25-question web design/development exam
- 40-minute countdown timer
- Automatic scoring and database result storage
- Student result page after submission
- Teacher login and results dashboard
- CSV export (opens in Excel), printable PDF via browser
- Delete results and send invitations (email requires server mail configuration)

FILES
-----
index.php              Student registration/start page
start_exam.php         Validates registration and starts the exam
exam.php               25-question exam, timer, scoring and saving
submit.php             Legacy handler retained for compatibility
result.php             Student's own result / teacher's selected result
finish.php             Clears student session for a new attempt
config.php             Database + teacher login configuration
database.sql           MySQL database setup
teacher_login.php      Teacher login
teacher_dashboard.php  Teacher results dashboard
export_excel.php       Export results as CSV for Excel
export_pdf.php         Print results / save as PDF from browser
send_invitation.php    Email invitation form (requires mail server)
delete_result.php      Delete a result
logout.php             Teacher logout

LOCAL TESTING WITH XAMPP
------------------------
1. Start Apache and MySQL in XAMPP.
2. Copy the edgetchora_online_exam folder to:
   C:\xampp\htdocs\edgetchora_online_exam\
3. Open http://localhost/phpmyadmin
4. Import database.sql.
5. Check config.php if your MySQL username/password differs.
6. Open http://localhost/edgetchora_online_exam/
7. Teacher login:
   Username: Teacher
   Password: Nimo2280@!
   Change these credentials in config.php before using this online.

NOTES
-----
- CSV is supported directly by PHP and can be opened with Excel.
- export_pdf.php uses the browser print dialog; choose "Save as PDF".
- Email invitations require a configured PHP mail transport. A localhost URL
  is only useful on the same computer; use your public website URL when hosted.
- Do not use the default teacher password on a public website. Use HTTPS.


RESULT SAVE FIX
---------------
The exam submission now writes the student's score inside a database transaction and shows a useful error if MySQL rejects the insert. It also creates the expected results table if it is missing. The dashboard now reports a database/table error instead of failing silently.

IMPORTANT: Replace the files in the folder actually used by your browser URL. If your URL is
localhost/edgetchora_online_exam_system/edgetchora_online_exam/teacher_dashboard.php
then copy these files into
C:\xampp\htdocs\edgetchora_online_exam_system\edgetchora_online_exam\
(overwrite the existing files after making a backup). Then submit a test exam and refresh Teacher Dashboard.
