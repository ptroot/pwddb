<h1>Basic Password Manager</h1>
<p>
Here is a database to store passwords. Starting from the top, you have groups of accounts. 
<br>Accounts can have multiple logins. They can also have optional account and routing numbers
<br>Multiple (old) passwords can be stored for those times when reusing passwords is an issue. Passwords are saved by date input. 
<p>Currently, it is using a maria database (mysql), but the web page has been written to separate the connection to the database into just
one library file. I plan to port it next to SQL express. Also, will figure out having a web server on Windows. 
<p>Also, I'm planning to add another password not saved in a file, which would be used to encrypt the passwords in the database.
<p>Start by setting up a maria server and add a user capable of creating a database.
<br>I made it in a lxc container, to keep it separate from the main network. 
<ul><li>Next create the pwds database with the <i>mariadb/mypwds.sql</i> script.
<li>Encrypt the password for the user using the <i>encrypt.php</i> script and enter that into <i>vars.php</i>, and update the encryption key in <i>book_lib.php</i>.
<li>There is basic command line with the <i>list.pl</i> perl script. There is also examples for reading in data from csv. But the php interface is pretty easy. 

Paul Root - March 2026

