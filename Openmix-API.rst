====================
Openmix API for PHP
====================

AnkeenaProperties
=================

Contains constants used to make requests for Ankeena properties

Constants
----------

ALIVE
^^^^^^

(boolean) Set to true if data was recently fetched, false if the last fetch failed.

Example::

     $value = $request->ankeena(AnkeenaProperties::ALIVE);

AVG_CACHE_BW
^^^^^^^^^^^^^

(real) Average Cache Bandwidth (MB/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::AVG_CACHE_BW); 

AVG_CONN_RATE
^^^^^^^^^^^^^^

(real) Average Connection Rate (per Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::AVG_CONN_RATE); 

AVG_CPU
^^^^^^^^

(real) Average CPU Utilization (%)

Example::

     $value = $request->ankeena(AnkeenaProperties::AVG_CPU); 

AVG_DISK_BW
^^^^^^^^^^^^

(real) Average Disk Bandwidth (MB/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::AVG_DISK_BW); 

AVG_HTTP_TXN
^^^^^^^^^^^^^

(real) Average HTTP Transaction Rate(per Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::AVG_HTTP_TXN);

AVG_ORIGIN_BW
^^^^^^^^^^^^^^

(real) Average Origin Bandwidth (MB/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::AVG_ORIGIN_BW);

CURRENT_BW
^^^^^^^^^^^

(real) Current Bandwidth (MB/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::CURRENT_BW);

CURRENT_CACHE_BW
^^^^^^^^^^^^^^^^^

(real) Average Cache Bandwidth (MB/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::CURRENT_CACHE_BW);

CURRENT_DISK_BW
^^^^^^^^^^^^^^^^

(real) Current Disk Bandwidth (MB/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::CURRENT_DISK_BW);

CURRENT_ORIGIN_BW
^^^^^^^^^^^^^^^^^^

(real) Current Origin Bandwidth (MB/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::CURRENT_ORIGIN_BW);

CURRENT_PROXY_RATE
^^^^^^^^^^^^^^^^^^^

(real) Current Proxy Rate(MBytes/Sec)

Example::

     $value = $request->ankeena(AnkeenaProperties::CURRENT_PROXY_RATE);

TOTAL_ACTIVE_CONNS
^^^^^^^^^^^^^^^^^^^

(integer) Total Number of Active Connections

Example::

     $value = $request->ankeena(AnkeenaProperties::TOTAL_ACTIVE_CONNS);

TOTAL_HTTP_ACTIVE_CONNS
^^^^^^^^^^^^^^^^^^^^^^^^

(integer) Total Number of HTTP Active Connections

Example::

     $value = $request->ankeena(AnkeenaProperties::TOTAL_HTTP_ACTIVE_CONNS);

TOTAL_RTSTREAM_ACTIVE_CONNS
^^^^^^^^^^^^^^^^^^^^^^^^^^^^

(integer) Total Number of RT-Stream Connections

Example::

     $value = $request->ankeena(AnkeenaProperties::TOTAL_RTSTREAM_ACTIVE_CONNS);

TOTAL_TUNNEL_ACTIVE_CONNS
^^^^^^^^^^^^^^^^^^^^^^^^^^

(integer) Total Number of Active Tunnel Connections

Example::

     $value = $request->ankeena(AnkeenaProperties::TOTAL_TUNNEL_ACTIVE_CONNS);

Configuration
=============

An object implementing the Configuration interface is passed to the
OpenmixApplication object's init method.

The object is used to define the input requirements of the application
and to define the response profiles.  This information is used by the
worker during initialization.  The worker will place an application in
fallback mode if it cannot provide the input required by the application,
and it will map unknown responses to a special reporting customer.

Methods
--------

declareInput($what, $who)
^^^^^^^^^^^^^^^^^^^^^^^^^^

$what -> a property from one of the properties API objects
$who -> a comma separated list of providers of interest for this type

If $what is from RequestProperties or GeoProperties
then it is about the current request and needs no qualifiers.  If it
is from another properties object, then it needs a qualifier to indicate
which providers it applies to.

Example::

     $config->declareInput(RadarProbeTypes::HTTP_RTT, 'provider_a,provider_b, provider_c');


declareResponseOption($nickname, $cname, $ttl)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

This lets us know about a response option.  You select
these via the $Response->selectProvider($nickname) - then you
can override or update the specific properties on a per
response basis.

Example::

     $config->declareResponseOption('provider_a', 'a.example.com', 60);

declareReasonCode($code)
^^^^^^^^^^^^^^^^^^^^^^^^^

Declare a reason code to return via setReasonCode

Example::

     $config->declareReasonCode('A');

declareResponseSignal($signal)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Name a signal that you want to return via response->emitSignal

EDNSProperties
==============



Constants
----------

MARKET
^^^^^^^

(string) A two-letter code identifying the geographic market where the
request's client is located.

+------+---------------+
| Code | Market        |
+======+===============+
| NA   | North America |
+------+---------------+
| OC   | Oceania       |
+------+---------------+
| EU   | Europe        |
+------+---------------+
| AS   | Asia          |
+------+---------------+
| AF   | Africa        |
+------+---------------+
| SA   | South America |
+------+---------------+

Example::

     $value = $request->geo(EDNSProperties::MARKET);

COUNTRY
^^^^^^^^

(string) ISO 3166-1 alpha-2 code assigned to the country where the
request's client is located

ASN
^^^^

(integer) ASN (Autonomous System Number) assigned to the network of the
request's origin

ENABLE
^^^^^^^

DEPRECATED

This setting was previously used for enabling EDNS support. However,
EDNS support is now enabled by default so this setting is replaced
with `DISABLE`.

Returns true in the `service` function if EDNS is enabled and we
have an EDNS_IP set.

DISABLE
^^^^^^^^

Disables EDNS support for an application. This can be used in the
`init` method to disable the use of EDNS for the application.

FusionProperties
================

Contains constants used to query Fusion reporting data.

Constants
----------

GB
^^^

(real) The mount of content delivered by this provider since the beginning
of the month.

Example::

     $value = $request->fusion(FusionProperties::GB);

MBPS
^^^^^

(real) The rate of content being delivered by this provider right now.

Example::

     $value = $request->fusion(FusionProperties::MBPS);

GeoProperties
=============



Constants
----------

MARKET
^^^^^^^

(string) A two-letter code identifying the geographic market where the
request's nameserver is located.

+------+---------------+
| Code | Market        |
+======+===============+
| NA   | North America |
+------+---------------+
| OC   | Oceania       |
+------+---------------+
| EU   | Europe        |
+------+---------------+
| AS   | Asia          |
+------+---------------+
| AF   | Africa        |
+------+---------------+
| SA   | South America |
+------+---------------+

Example::

     $value = $request->geo(GeoProperties::MARKET);

COUNTRY
^^^^^^^^

(string) ISO 3166-1 alpha-2 code assigned to the country where the
request's nameserver is located.  See
`Wikipedia <http://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements>`_.

Example::

     $value = $request->geo(GeoProperties::COUNTRY);

ASN
^^^^

(integer) ASN (Autonomous System Number) assigned to the network of the
request's origin.

Example::

     $value = $request->geo(GeoProperties::ASN);

Lifecycle
=========

The Lifecycle interface must be implemented by the OpenmixApplication class.

Methods
--------

init($config)
^^^^^^^^^^^^^^

This is called by the system to declare the input requirements for the
application and to define the response profiles produced by the application.

The function is called once, and can also be used to initialize internal
data structures and variables for the application.

service($request, $response, $utilities)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

This function is called to handle each request.

NewrelicProperties
==================

Contains constants used to make requests for Newrelic properties

Example::

     public function service($request, $response, $utilities)
     {
         $cpu = $request->newrelic(NewrelicProperties::CPU);
     }

Constants
----------

APDEX
^^^^^^

(real) Apdex value returned from Newrelic

CPU
^^^^

(real) CPU value returned from Newrelic

MEMORY
^^^^^^^

(real) Memory value returned from Newrelic

ERRORS
^^^^^^^

(real) Errors value returned from Newrelic

RESPONSE_TIME
^^^^^^^^^^^^^^

(real) Response time returned from Newrelic

THROUGHPUT
^^^^^^^^^^^

(real) Throughput value returned from Newrelic

DB
^^^

(real) DB value returned from Newrelic

PulseProperties
===============

These properties allow access to the data provided by the Pulse and Sonar.

Constants
----------

LOAD
^^^^^

(string) Contains the contents of a file that the provider loads
periodically.  This may be used for dynamic configuration of an
Openmix application.

Example::

     $data = $request->pulse(PulseProperties::LOAD);

LIVE
^^^^^

(real) A percentage of the number of Sonar pings that are positive.

Example::

     $data = $request->pulse(PulseProperties::SONAR);

SONAR
^^^^^^



RadarProbeTypes
===============



Constants
----------

AVAILABILITY
^^^^^^^^^^^^^

(real) Percentage of successful visits; returns a number from 0-100

Example::

     $value = $request->radar(RadarProbeTypes::AVAILABILITY);

HTTP_RTT
^^^^^^^^^

(real) Response time

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_RTT);

HTTP_CUSTOM
^^^^^^^^^^^^

(real) Time to load a custom probe

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_CUSTOM);

HTTP_XL
^^^^^^^^

Not used.

HTTP_KBPS
^^^^^^^^^^

(real) Measures throughput time for large objects, generally 100KB

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_KBPS);

RTMP_CONNECT
^^^^^^^^^^^^^

(real) Internet streaming connect time

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_CONNECT);

RTMP_BUFFER
^^^^^^^^^^^^

(real) Internet streaming time to buffer

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_BUFFER);

RTMP_KBPS
^^^^^^^^^^

(real) Internet streaming throughput

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_KBPS);

SSL_RTT
^^^^^^^^

(real) Response time for secure requests

Example::

     $value = $request->radar(RadarProbeTypes::SSL_RTT);

SSL_CUSTOM
^^^^^^^^^^^

(real) Time to load a custom probe over a secure connection.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_CUSTOM);

SSL_KBPS
^^^^^^^^^

(real) Measures throughput time for large objects served over a secure connection,
generally 100KB

Example::

     $value = $request->radar(RadarProbeTypes::SSL_KBPS);

Request
=======

An object implementing the Request interface is passed to the
OpenmixApplication object's service method.

Methods
--------

request($requestProperty)
^^^^^^^^^^^^^^^^^^^^^^^^^^


Example::

     $value = $request->request(RequestProperties::HOSTNAME);

radar($radarProbeType)
^^^^^^^^^^^^^^^^^^^^^^^


Example::

     $value = $request->radar(RadarProbeTypes::HTTP_RTT);

geo($geoProperty)
^^^^^^^^^^^^^^^^^^


Examples::

     $country = $request->geo(GeoProperties::COUNTRY);
     $market = $request->geo(GeoProperties::MARKET);
     $asn = $request->geo(GeoProperties::ASN);

pulse($pulseProperty)
^^^^^^^^^^^^^^^^^^^^^^



Examples::

     $dataArray = $request->pulse(PulseProperties::LOAD);

fusion($fusionProperty)
^^^^^^^^^^^^^^^^^^^^^^^^


Examples::

     $dataArray = $request->fusion(FusionProperties::GB);

ankeena($ankeenaProperty)
^^^^^^^^^^^^^^^^^^^^^^^^^^


Examples::

     $dataArray = $request->ankeena(AnkeenaProperties::TOTAL_ACTIVE_CONNS);

newrelic($newrelicProperty)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^



RequestProperties
=================



Constants
----------

HOSTNAME
^^^^^^^^^

(string) This is the "hostname" of the Openmix app that processed the
request.  This bears some explanation because it's a bit of a misnomer
that has persisted for historical reasons.  It is not necessarily
the hostname of the request, as you might think.  Rather it's the **optional**
leftmost portion of the Openmix app ID, which you can set to be anything
you want when creating CNAME records mapping your subdomain(s) to the
Openmix app.  In this way you can have a single Openmix app provide DNS
routing for multiple subdomains, and identify the subdomain of the
request from within the app.

For example, to handle the subdomains www.example.com, video.example.com
and downloads.example.com with the Openmix app having an ID of
2-01-29a4-0001.cdx.cedexis.net, you might create CNAME records like this::

    www        IN  CNAME  www.2-01-29a4-0001.cdx.cedexis.net
    video      IN  CNAME  video.2-01-29a4-0001.cdx.cedexis.net
    downloads  IN  CNAME  downloads.2-01-29a4-0001.cdx.cedexis.net

From within the app::

    class OpenmixApplication implements Lifecycle
    {
        public function init($config)
        {
            $config->declareInput(RequestProperties::HOSTNAME);
        }
        
        public function service($request,$response,$utilities)
        {
            $hostname = $request->request(RequestProperties::HOSTNAME);

            // Now $hostname is one of: www, video, downloads.
            // You can use this data in your app's business logic.
        }
    }

IP
^^^

(string) The IP address of the user's nameserver

Example::

     $value = $request->request(RequestProperties::IP);

WORKERID
^^^^^^^^^

(string) The id of the worker processing the request

Some worker ID examples:

    * worker-opx1.jfk.hw.prod
    * worker-opx1.mia.hw.prod
    * worker-opx1.sin.edg.prod
    * worker-opx1.ord.edg.prod

Customers will generally be interested in the second part of this value, which
represents the **location** of the worker handling the request.  Please
contact `Sales <mailto:sales@cedexis.com>`_ for a list of available locations.

From within the app::

    class OpenmixApplication implements Lifecycle
    {
        public function init($config)
        {
            $config->declareInput(RequestProperties::WORKERID);
        }
        
        public function service($request,$response,$utilities)
        {
            $worker_id = $request->request(RequestProperties::WORKERID);

            // $worker_id is now something like: worker-opx1.ord.edg.prod
            $location = explode('.', $worker_id)[1];
            
            // Now you can use the location in your app's business logic.
            
        }
    }

      

Response
========

An object implementing the Response interface is passed to the
OpenmixApplication object's service method.

Methods
--------

selectProvider($provider)
^^^^^^^^^^^^^^^^^^^^^^^^^^

Called when you have a fixed response profile for a given provider.

Example::

     $response->selectProvider('provider_a');

respond($provider, $cname)
^^^^^^^^^^^^^^^^^^^^^^^^^^^

Called when you want to respond with the provider and hostname - equivalent to return "host.name,provider"
Openmix now allows you to respond with an A record instead of CNAME only. To respond back with an A record,
call respond() and provide an IP Address instead of CNAME. 

while $response->respond('example.com') will respond with a CNAME record.

IP Addresses can be in the form of 'a.b.c.d', 'a.b.c', 'a.b', 'a' where a,b,c,d are between  0 and 255 inclusive.

Example::

     $response->respond('provider_a', 'a.example.com');
     $response->respond('provider_a', '1.2.3.4'); will respond back with an A record

setCName($cname)
^^^^^^^^^^^^^^^^^

Override the CNAME to return. This method is only effective if called **after**
`$utilities->selectRandom()` or `$response->selectProvider()` are called.

Example::

     $response->setCName('other.example.com');

setTTL($ttl)
^^^^^^^^^^^^^

Override the TTL to return.

Example::

     $response->setTTL(100);

setReasonCode($code)
^^^^^^^^^^^^^^^^^^^^^

Sets the reason code to one of the values defined by $config->declareReasonCode().

Example::

     $response->setReasonCode('A');

emitSignal($signal, $value, $location)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^


if location==null, the current request location is used

Utilities
=========

An object implementing the Utilities interface is passed to the
OpenmixApplication object's service method.

Methods
--------

selectRandom()
^^^^^^^^^^^^^^^

Choose a random provider from the set of all options.

Example::

     $utilities->selectRandom();

