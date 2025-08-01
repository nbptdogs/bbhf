#!/usr/bin/perl
require "austinfarm.setup";  # File that contains all the variables.

print "Content-type: text/html\n\n";
&Read_Parse;


######## Error Checking


        &no_yourname unless $form{'name'};

        &no_youremail unless $form{'email'};


        &no_valid_email unless (($form{'email'} eq '') || (($form{'email'}
 ne '') &&
        ($form{'email'} =~ /\w@\w/)));


$name = $form{'name'};
$email = $form{'email'};
$category = $form{'category'};
$message = $form{'message'};


############# Sending the email

open(MAIL, "|$MAILPROG -t");
print MAIL "To: win\@austinfarm.com\n";
print MAIL "FROM: ContactUs\@austinfarm.com\n";
print MAIL "SUBJECT: Contact Us Email\n\n";
print MAIL "$name\n";
print MAIL "$email\n";
print MAIL "$category\n";
print MAIL "$message\n";
print MAIL "\n";
close (MAIL);




############## HTML Output

print "<html><title>Email sent!</title>\n";

print "<script language=\"JavaScript\">\n";

print "<!--Begining of Javascript--\n";
print "  parent.location.href=\"http://www.austinfarm.com/index.htm\"\;\n";
print "//--End of JavaScript code-->\n";

print "</script>\n";






exit;

############ Subroutines ################


sub no_youremail {
   print "<html><head><title>No Email</title></head>\n";
   print "<body bgcolor=\"#eeeeee\"><h2><font face=\"arial\" color=\"navy\">Your Email appears to be blank</font></h2>\n";
   print "Please use the Back button on your browser to go back\n";
   print "and enter your email address.<p>\n";
   print "\n</body></html>\n";
   exit;
}


sub no_friendemail {
   print "<html><head><title>No Email</title></head>\n";
   print "<body bgcolor=\"#eeeeee\"><h2><font face=\"arial\" color=\"navy\">Friend's email appears to be blank</font></h2>\n";
   print "Please use the Back button on your browser to go back\n";
   print "and enter your friend's email address.<p>\n";
   print "\n</body></html>\n";
   exit;
}


sub no_yourname {
   print "<html><head><title>No Name</title></head>\n";
   print "<body bgcolor=\"#eeeeee\"><h2><font face=\"arial\" color=\"navy\">Your name appears to be blank</font></h2>\n";
   print "Please use the Back button on your browser to go back\n";
   print "and enter your name.<p>\n";
   print "\n</body></html>\n";
   exit;
}


sub no_friendname {
   print "<html><head><title>No Name</title></head>\n";
   print "<body bgcolor=\"#eeeeee\"><h2><font face=\"arial\" color=\"navy\">Friend's name appears to be blank</font></h2>\n";
   print "Please use the Back button on your browser to go back\n";
   print "and enter your friend's name.<p>\n";
   print "\n</body></html>\n";
   exit;
}

sub no_valid_email
{
   print "<html><head><title>Invalid E-Mail Address</title></head>\n";
   print "<body bgcolor=\"#eeeeee\">\n";
   print "<h2><font face=\"arial\" color=\"navy\">Invalid E-Mail Address</font></h2>\n";
   print "You must specify a valid email address.\n";
   print "Please use the Back button on your browser to go back\n";
   print " and enter a valid email address.<p>\n";
   print "</body></html>\n";
   exit;
} 



