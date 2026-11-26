#!/usr/bin/env perl

use LWP::Simple;
use LWP::UserAgent       ();
use JSON;
use DDP;
use DateTime;
use CGI;

use HTML::Make::Calendar 'calendar';



use strict;
our $token ;
our $domainname;

do './config.pl';


my $log_config = q{
############################################################
# A simple root logger with a Log::Log4perl::Appender::File 
# file appender in Perl.
############################################################
log4perl.rootLogger=DEBUG, LOGFILE
 
 log4perl.appender.LOGFILE=Log::Log4perl::Appender::File
 log4perl.appender.LOGFILE.filename=/tmp/immast.log
 log4perl.appender.LOGFILE.mode=append
  
  log4perl.appender.LOGFILE.layout=PatternLayout
  log4perl.appender.LOGFILE.layout.ConversionPattern=[%r] %c - %m%n


};

use Log::Log4perl;

Log::Log4perl->init(\$log_config) ;

my $logger = Log::Log4perl->get_logger();


my $functionname = 'core_course_get_courses_by_field';
my $restformat = 'json'; 

my $q = CGI->new;
 
my $serverurl = $domainname . '/webservice/rest/server.php'. '?wstoken=' . $token . '&wsfunction='.$functionname ;

print STDERR "running script\n" ;

 # Process an HTTP request
 my $category_id   = $q->param('category_id');
 if ($category_id) {
	$serverurl .= "&field=category&value=$category_id";
 }

$logger->debug( "getting courses for category id: $category_id");

$restformat = ($restformat == 'json')?'&moodlewsrestformat=' . $restformat:'';

my $url = $serverurl . $restformat;

print STDERR "url: $url\n";

my $ua  = LWP::UserAgent->new( protocols_allowed => ['http', 'https'], timeout           => 10);
$ua->agent('Mozilla/5.0');
 
my $response = $ua->get($url);

my $content ;

if ($response->is_success) {
    $content = $response->decoded_content;
}
else {
    die $response->status_line;
}


my $data = decode_json ($content) ;

my $courses_list ;
my %courses;

# my %cat2color = (
#    9 => '#c00000'
# , 10 => '#0070c0'
# , 11 => '#ffabd5'
# , 14 => '#7030a0'
# , 30 => '#4c7080'
# , 31 => '#1ac01e'
# , 32 => '#00594c'
# , 33 => '#d909e9'
# , 34 => '#c7f2fb'
# , 35 => '#ffc000'
# , 36 => '#319517'
# , 38 => '#ce8a28'
# , 39 => '#806000'
# , 40 => '#a7c4d1'
# , 42 => '#757247'
# , 41 => '#eb6919'
# , 44 => '#385623'
# , 46 => '#9cc2e5'
# , 47 => '#cf7d9a'
# , 48 => '#00b050'
# , 50 => '#00b050'
# , 51 => '#153553'
# , 52 => '#2bc8c8'
# , 53 => '#319517'
# );
my %cat2color = (
	'10' => '#2e75b6',
	'51' => '#9dc3e6',
	'14' => '#333f50',
	'52' => '#dae3f3',
	'54' => '#c5e0b4',
	'33' => '#ffd966',
	'32' => '#ff3b8a',
	'31' => '#ccff99',
	'50' => '#2e5c00',
	'23' => '#33cc33',
	'55' => '#708b39',
	'38' => '#a5a5a5',
	'56' => '#6e562c',
	'11' => '#d48482',
	'35' => '#f9f303',
	'9' => '#973007',
	'46' => '#00b0f0',
	'30' => '#afabab',
	'40' => '#70ad47',
	'41' => '#ffff99',
	'57' => '#a6a6a6',
	'58' => '#22518a',
);

foreach my $d (@{$data->{courses}} ) {
	my $startdate_obj = DateTime -> now( epoch => $d->{startdate} || 0, time_zone => 'Asia/Kolkata') ;
	my $enddate_obj = DateTime -> now( epoch => $d->{enddate} || 0, time_zone => 'Asia/Kolkata') ;

	print STDERR sprintf("Date: %s\n", $startdate_obj->dmy);
	my $startdate = $startdate_obj->ymd ;
	my $category_id  =  $d->{categoryid};
	my $color = $cat2color{$category_id} ;
	my $d =  {
		displayname => $d->{displayname} ,
		startdate => $d->{startdate},
		enddate => $d->{enddate},
		summary => $d->{summary},
		categoryid => $d->{categoryid} ,
		color => $color ,
		startdateymd => $startdate ,
		course_id => $d->{id}  ,
	};

	$logger->debug ( sprintf ( "start date: %s , end date: %s, course: %s" , $startdate_obj->dmy , $enddate_obj -> dmy , $d->{displayname} ));
	push @{$courses_list} , $d; 

	my $day = $startdate_obj->clone;

	for ( ; $day <=  $enddate_obj ; $day ->  add_duration( new DateTime::Duration( days=>1)) ) {
		my $date_str = $day->dmy ;
		# print STDERR sprintf ("\tdate: %s" , $date_str);
		$logger->debug ( sprintf ("\tdate: %s" , $date_str));
		push @{$courses{$date_str}}  , $d;
	}
	


}



my $this_month = DateTime->now(@_)->truncate( to => 'month' );


my $dayc = sub {
	my ($cdata , $date, $td) = @_;

	my $date_ymd = sprintf "%02d-%02d-%02d" , $date->{dom} , $date->{month} ,  $date ->{year} ;
	my $data = HTML::Make->new ('span' , nocheck => 1) ;

	# $logger->debug ( "checking date: $date_ymd" );

	if ( exists $courses{$date_ymd}) {
		my $d = $courses{$date_ymd}->[0];
		my $color = $d->{color};
		my $course_name = $d->{displayname};
		$data -> add_text( sprintf qq{<a href="https://courses.immast.org/course/view.php?id=%s" title="%s" style="color: #ffffff">%s</a>}, $d->{course_id} , $d->{displayname} , $date->{dom} );
		$td -> push ($data);
		$td->add_attr ( 'style' => "background-color: $color" , title => "$course_name"   );
	} else {

		$data -> add_text( sprintf "%s" , $date->{dom} );
		$td -> push ($data);

	}

};

print "Content-type: text/html\r\n\r\n";
for (0..3) {
	my $cal = calendar ( month => $this_month->month , year => $this_month -> year, dayc => $dayc );
	print "<!-- month starts -->";
	print qq{\n<div class="col-sm-6 calendar">};
	my $cal_html = $cal -> text;
	$cal_html =~ s#<th colspan="10">#<th class="month" colspan="8">#;
	print  $cal_html;
	print qq{\n</div>};
	print "<!-- month ends -->";
	$this_month-> add_duration( new DateTime::Duration( months=>1));
}


my $html = q!

<table class="cal-month">
          <tbody>
            <tr>
              <th class="month" colspan="7">March 2022</th>
            </tr>
            <tr>
              <th class="cal-dow">Mo</th>
              <th class="cal-dow">Tu</th>
              <th class="cal-dow">We</th>
              <th class="cal-dow">Th</th>
              <th class="cal-dow">Fr</th>
              <th class="cal-dow">Sa</th>
              <th class="cal-dow">Su</th>
            </tr>
                
            <tr class="cal-week">
              <td class="cal-day cal-noday"></td>
              <td class="cal-day cal-tue"><span class="cal-dom">1</span></td>
              <td class="cal-day cal-wed"><span class="cal-dom">2</span></td>
              <td class="cal-day cal-thu"><span class="cal-dom">3</span></td>
              <td class="cal-day cal-fri"><span class="cal-dom"><a class="active" href="">4</a></span></td>
              <td class="cal-day cal-sat"><span class="cal-dom"><a class="list-number" href="">5</a></span></td>
              <td class="cal-day cal-sun"><span class="cal-dom">6</span></td>
            </tr>
            <tr class="cal-week">
              <td class="cal-day cal-mon"><span class="cal-dom">7</span></td>
              <td class="cal-day cal-tue"><span class="cal-dom"><a class="active" href="">8</a></span></td>
              <td class="cal-day cal-wed"><span class="cal-dom">9</span></td>
              <td class="cal-day cal-thu"><span class="cal-dom"><a class="course-number" href="">10</a></span></td>
              <td class="cal-day cal-fri"><span class="cal-dom">11</span></td>
              <td class="cal-day cal-sat"><span class="cal-dom">12</span></td>
              <td class="cal-day cal-sun"><span class="cal-dom">13</span></td>
            </tr>
            <tr class="cal-week">
              <td class="cal-day cal-mon"><span class="cal-dom">14</span></td>
              <td class="cal-day cal-tue"><span class="cal-dom">15</span></td>
              <td class="cal-day cal-wed"><span class="cal-dom">16</span></td>
              <td class="cal-day cal-thu"><span class="cal-dom">17</span></td>
              <td class="cal-day cal-fri"><span class="cal-dom"><a class="red" href="">18</a></span></td>
              <td class="cal-day cal-sat"><span class="cal-dom">19</span></td>
              <td class="cal-day cal-sun"><span class="cal-dom">20</span></td>
            </tr>
            <tr class="cal-week">
              <td class="cal-day cal-mon"><span class="cal-dom">21</span></td>
              <td class="cal-day cal-tue"><span class="cal-dom"><a class="red" href="">22</a></span></td>
              <td class="cal-day cal-wed"><span class="cal-dom">23</span></td>
              <td class="cal-day cal-thu"><span class="cal-dom">24</span></td>
              <td class="cal-day cal-fri"><span class="cal-dom">25</span></td>
              <td class="cal-day cal-sat"><span class="cal-dom">26</span></td>
              <td class="cal-day cal-sun"><span class="cal-dom"><a class="list-number" href="">27</a></span></td>
            </tr>
            <tr class="cal-week">
              <td class="cal-day cal-mon"><span class="cal-dom">28</span></td>
              <td class="cal-day cal-tue"><span class="cal-dom">29</span></td>
              <td class="cal-day cal-wed"><span class="cal-dom">30</span></td>
              <td class="cal-day cal-thu"><span class="cal-dom">31</span></td>
              <td class="cal-day cal-noday"></td>
              <td class="cal-day cal-noday"></td>
              <td class="cal-day cal-noday"></td>
            </tr>
            <tr>
              <th class="footer" colspan="7"></th>
            </tr>
          </tbody>
        </table>

!;

#$html = $html1;

