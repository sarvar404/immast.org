#!/usr/bin/env perl

use LWP::Simple;
use LWP::UserAgent       ();
use JSON;
use DDP;
use DateTime;

use strict;
our $token ;
our $domainname;

do './config.pl';
my $functionname = 'core_course_get_courses';
my $restformat = 'json'; 

my $serverurl = $domainname . '/webservice/rest/server.php'. '?wstoken=' . $token . '&wsfunction='.$functionname;

$restformat = ($restformat == 'json')?'&moodlewsrestformat=' . $restformat:'';

my $url = $serverurl . $restformat;
 
my $ua  = LWP::UserAgent->new( protocols_allowed => ['http', 'https'], timeout           => 10);
 
my $response = $ua->get($url);

print STDERR "url: $url\n";

my $content ;

if ($response->is_success) {
    $content = $response->decoded_content;
}
else {
    die $response->status_line;
}

my $data = decode_json ($content);



print "Content-type: application/json\r\n\r\n";

my $courses_list ;

my @color = qw( color1 color2 color3 color4 color5 color6 color7);

foreach my $d (@$data) {
	my $startdate = DateTime -> now( epoch => $d->{startdate} || 0);
	
	my $category_id  =  $d->{categoryid};
	my $color = $color[ $category_id % scalar( @color) ];

	my $data = {
		displayname => $d->{displayname},
		startdate => $d->{startdate},
		enddate => $d->{enddate},
		summary => $d->{summary},
		categoryid => $d->{categoryid} ,
		startdateymd => $startdate->ymd() ,
		color => $color ,
	};
	push @{$courses_list} , $data ;
}

my $response = encode_json ({ courses => $courses_list } );
print $response;
