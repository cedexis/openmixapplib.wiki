===================
Openmix API for PHP
===================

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
-------

declareInput($what, $who)
^^^^^^^^^^^^^^^^^^^^^^^^^

$what -> a property from one of the properties API objects
$who -> a comma separated list of providers of interest for this type

If $what is from RequestProperties or GeoProperties
then it is about the current request and needs no qualifiers.  If it
is from another properties object, then it needs a qualifier to indicate
which providers it applies to.

Example::

     $config->declareInput(RadarProbeTypes::HTTP_RTT, 'provider_a,provider_b, provider_c');


declareResponseOption($nickname, $cname, $ttl)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

This lets us know about a response option.  You select
these via the $Response->selectProvider($nickname) - then you
can override or update the specific properties on a per
response basis.

Example::

     $config->declareResponseOption('provider_a', 'a.example.com', 60);

declareReasonCode($code)
^^^^^^^^^^^^^^^^^^^^^^^^

Declare a reason code to return via setReasonCode

Example::

     $config->declareReasonCode('A');

declareResponseSignal($signal)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Name a signal that you want to return via response->emitSignal

EDNSProperties
==============



Constants
---------

MARKET
^^^^^^

*(string)* A two-letter code identifying the geographic market where the
request's client is located.  **Always upper case.**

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
^^^^^^^

*(string)* ISO 3166-1 alpha-2 code assigned to the country where the
request's client is located.  **Always upper case.**

ASN
^^^

*(integer)* ASN (Autonomous System Number) assigned to the network of the
request's origin.

ENABLE
^^^^^^

DEPRECATED

This setting was previously used for enabling EDNS support. However,
EDNS support is now enabled by default so this setting is replaced
with `DISABLE`.

Returns true in the `service` function if EDNS is enabled and we
have an EDNS_IP set.

DISABLE
^^^^^^^

Disables EDNS support for an application. This can be used in the
`init` method to disable the use of EDNS for the application.

FusionProperties
================

Contains constants used to query Fusion reporting data.

Constants
---------

CUSTOM
^^^^^^

*(string)* Contains the contents of a file that the provider loads
periodically.  This may be used for dynamic configuration of an
Openmix application.

Example::

     $data = $request->pulse(FusionProperties::CUSTOM);

     // $data now points to an object like:
     // array(
     //     <provider 1 alias>: <string>,
     //     <provider 2 alias>: <string>,
     //     <provider 3 alias>: <string>
     // );


GB
^^

*(real)* The mount of content delivered by this provider since the beginning
of the month.

Example::

     $value = $request->fusion(FusionProperties::GB);

MBPS
^^^^

*(real)* The rate of content being delivered by this provider right now.

Example::

     $value = $request->fusion(FusionProperties::MBPS);

GeoProperties
=============



Constants
---------

MARKET
^^^^^^

*(string)* A two-letter code identifying the geographic market where the
request's nameserver is located.  **Always upper case.**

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
^^^^^^^

*(string)* ISO 3166-1 alpha-2 code assigned to the country where the
request's nameserver is located.  **Always upper case.**

See `Wikipedia <http://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements>`_.

Example::

     $value = $request->geo(GeoProperties::COUNTRY);

ASN
^^^

*(integer)* ASN (Autonomous System Number) assigned to the network of the
request's origin.

Example::

     $value = $request->geo(GeoProperties::ASN);

Lifecycle
=========

The Lifecycle interface must be implemented by the OpenmixApplication class.

Methods
-------

init($config)
^^^^^^^^^^^^^

This is called by the system to declare the input requirements for the
application and to define the response profiles produced by the application.

The function is called once, and can also be used to initialize internal
data structures and variables for the application.

service($request, $response, $utilities)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

This function is called to handle each request.

MonitorsProperties
==================

Contains constants used to make requests for Newrelic properties

Example::

     public function service($request, $response, $utilities)
     {
         $cpu = $request->monitors(MonitorsProperties::CATCHPOINT);
     }

Constants
---------

CATCHPOINT
^^^^^^^^^^

(integer) Catchpoint node number for request, if applicable (or 0)

KEYNOTE
^^^^^^^

(integer) Catchpoint node number for request, if applicable (or 0)

GOMEZ
^^^^^

(integer) Catchpoint node number for request, if applicable (or 0)

NewrelicProperties
==================

Contains constants used to make requests for Newrelic properties

Example::

     public function service($request, $response, $utilities)
     {
         $cpu = $request->newrelic(NewrelicProperties::CPU);
     }

Constants
---------

APDEX
^^^^^

*(real)* Apdex value returned from Newrelic

CPU
^^^

*(real)* CPU value returned from Newrelic

MEMORY
^^^^^^

*(real)* Memory value returned from Newrelic

ERRORS
^^^^^^

*(real)* Errors value returned from Newrelic

RESPONSE_TIME
^^^^^^^^^^^^^

*(real)* Response time returned from Newrelic

THROUGHPUT
^^^^^^^^^^

*(real)* Throughput value returned from Newrelic

DB
^^

*(real)* DB value returned from Newrelic

PulseProperties
===============

These properties allow access to the data provided by the Pulse and Sonar.

Constants
---------

LOAD
^^^^

**Deprecated**: Please use $request->fusion(FusionProperties::CUSTOM) instead.

*(string)* Contains the contents of a file that the provider loads
periodically.  This may be used for dynamic configuration of an
Openmix application.

Example::

     $data = $request->pulse(PulseProperties::LOAD);

LIVE
^^^^

*(real)* A percentage of the number of Sonar pings that are positive.

Example::

     $data = $request->pulse(PulseProperties::SONAR);

SONAR
^^^^^



RackSpaceProperties
===================

Contains constants used to make requests for Newrelic properties

Example::

     public function service($request, $response, $utilities)
     {
         $cpu = $request->fusion(RackSpaceProperties::CPU);
     }

Constants
---------

CPU
^^^

*(real)* CPU value returned from Rackspace

MEMORY
^^^^^^

*(real)* Memory value returned from Rackspace

RXBYTES
^^^^^^^

*(real)* Response time returned from Rackspace

TXBYTES
^^^^^^^

*(real)* Throughput value returned from Rackspace

RadarProbeTypes
===============



Constants
---------

SSL_NAV_REDIRECT
^^^^^^^^^^^^^^^^

*(real)* Redirect time measured using the Navigation Timing API for requests
over HTTPS.

Defined as: fetchStart - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_REDIRECT);

RTMP_PLAYBACK_KBPS
^^^^^^^^^^^^^^^^^^

*(real)* Playback bitrate for RTMP.

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_PLAYBACK_KBPS);

HTTP_NAV_PAGELOAD
^^^^^^^^^^^^^^^^^

*(real)* Total page load time measured using the Navigation Timinig API.

Defined as: loadEventEnd - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_PAGELOAD);

HTTP_NAV_REDIRECT
^^^^^^^^^^^^^^^^^

*(real)* Redirect time measured using the Navigation Timinig API.

Defined as: fetchStart - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_REDIRECT);

HTTP_NAV_DNSLOOKUP
^^^^^^^^^^^^^^^^^^

*(real)* DNS lookup time measured using the Navigation Timinig API.

Defined as: domainLookupEnd - domainLookupStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_DNSLOOKUP);

HTTP_NAV_CONNECT
^^^^^^^^^^^^^^^^

*(real)* Connect time measured using the Navigation Timinig API.

Defined as: connectEnd - connectStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_CONNECT);

HTTP_NAV_SEND
^^^^^^^^^^^^^

*(real)* Send time measured using the Navigation Timinig API.

Defined as: responseStart - requestStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_SEND);

STREAM_AVAIL
^^^^^^^^^^^^

*(real)* Percentage of successful visits for HTTP streaming requests; returns
a number from 0-100.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_AVAIL);

HTTP_NAV_DOM
^^^^^^^^^^^^

*(real)* DOM load time measured using the Navigation Timinig API.

Defined as: domComplete - domLoading

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_DOM);

HTTP_NAV_LOADEVENT
^^^^^^^^^^^^^^^^^^

*(real)* Load event time measured using the Navigation Timinig API.

Defined as: loadEventEnd - loadEventStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_LOADEVENT);

HTTP_NAV_PAGELOAD_MOB
^^^^^^^^^^^^^^^^^^^^^

*(real)* Total page load time measured using the Navigation Timinig API for
mobile networks.

Defined as: loadEventEnd - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_PAGELOAD_MOB);

HTTP_NAV_REDIRECT_MOB
^^^^^^^^^^^^^^^^^^^^^

*(real)* Redirect time measured using the Navigation Timinig API for mobile
networks.

Defined as: fetchStart - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_REDIRECT_MOB);

SSL_NAV_SEND
^^^^^^^^^^^^

*(real)* Send time measured using the Navigation Timing API for requests over
HTTPS.

Defined as: responseStart - requestStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_SEND);

SSL_NAV_RECEIVE
^^^^^^^^^^^^^^^

*(real)* Receive time measured using the Navigation Timing API for requests
over HTTPS.

Defined as: responseEnd - responseStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_RECEIVE);

SSL_NAV_DNSLOOKUP_MOB
^^^^^^^^^^^^^^^^^^^^^

*(real)* DNS lookup time measured using the Navigation Timing API for
requests over HTTPS on mobile networks.

Defined as: domainLookupEnd - domainLookupStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_DNSLOOKUP_MOB);

STREAM_PLAYBACK_KBPS
^^^^^^^^^^^^^^^^^^^^

*(real)* Playback bitrate for HTTP streaming.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_PLAYBACK_KBPS);

SSL_NAV_PAGELOAD_MOB
^^^^^^^^^^^^^^^^^^^^

*(real)* Total page load time measured using the Navigation Timinig API for
requests over HTTPS on mobile networks.

Defined as: loadEventEnd - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_PAGELOAD_MOB);

SSL_NAV_REDIRECT_MOB
^^^^^^^^^^^^^^^^^^^^

*(real)* Redirect time measured using the Navigation Timinig API for requests
over HTTPS on mobile networks.

Defined as: fetchStart - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_REDIRECT_MOB);

HTTP_CUSTOM_MOB
^^^^^^^^^^^^^^^

*(real)* Time to load a custom probe on mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_CUSTOM_MOB);

SSL_AVAIL_MOB
^^^^^^^^^^^^^

*(real)* Percentage of successful visits for requests over HTTPS on mobile
networks; returns a number from 0-100.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_AVAIL_MOB);

HTTP_AVAIL_MOB
^^^^^^^^^^^^^^

*(real)* Percentage of successful visits on mobile networks; returns a number
from 0-100.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_AVAIL_MOB);

HTTP_COLD_MOB
^^^^^^^^^^^^^

*(real)* Time to connect and warm any CDN caches on mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_COLD_MOB);

HTTP_RTT_MOB
^^^^^^^^^^^^

*(real)* Response time for mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_RTT_MOB);

HTTP_KBPS_MOB
^^^^^^^^^^^^^

*(real)* Measures throughput time for large objects, generally 100KB, on
mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_KBPS_MOB);

SSL_COLD_MOB
^^^^^^^^^^^^

*(real)* Time to connect and warm any CDN caches for requests over HTTPS on
mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_COLD_MOB);

SSL_RTT_MOB
^^^^^^^^^^^

*(real)* Response time for requests over HTTPS on mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_RTT_MOB);

HTTP_COLD
^^^^^^^^^

*(real)* Time to connect and warm any CDN caches.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_COLD);

HTTP_RTT
^^^^^^^^

*(real)* Response time.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_RTT);

AVAIL
^^^^^

*(real)* Percentage of successful visits; returns a number from 0-100.

Example::

     $value = $request->radar(RadarProbeTypes::AVAIL);

AVAILABILITY
^^^^^^^^^^^^

Synonym for RadarProbeTypes::AVAIL.

HTTP_CUSTOM
^^^^^^^^^^^

*(real)* Time to load a custom probe.

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_CUSTOM);

RTMP_CONNECT
^^^^^^^^^^^^

*(real)* RTMP connect time.

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_CONNECT);

RTMP_KBPS
^^^^^^^^^

*(real)* Throughput for RTMP.

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_KBPS);

RTMP_BUFFER
^^^^^^^^^^^

*(real)* Buffer events per minute for RTMP.

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_BUFFER);

RTMP_AVAIL
^^^^^^^^^^

*(real)* Percentage of successful visits for RTMP; returns a number from 0-100.

Example::

     $value = $request->radar(RadarProbeTypes::RTMP_AVAIL);

STREAM_BUFFER
^^^^^^^^^^^^^

*(real)* Buffer events per minute for HTTP streaming.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_BUFFER);

SSL_NAV_CONNECT_MOB
^^^^^^^^^^^^^^^^^^^

*(real)* Connect time measured using the Navigation Timinig API for requests
over HTTPS on mobile networks.

Defined as: connectEnd - connectStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_CONNECT_MOB);

SSL_NAV_DOM
^^^^^^^^^^^

*(real)* DOM load time measured using the Navigation Timinig API for requests
over HTTPS.

Defined as: domComplete - domLoading

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_DOM);

SSL_NAV_RECEIVE_MOB
^^^^^^^^^^^^^^^^^^^

*(real)* Receive time measured using the Navigation Timing API for requests
over HTTPS on mobile networks.

Defined as: responseEnd - responseStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_RECEIVE_MOB);

SSL_NAV_LOADEVENT
^^^^^^^^^^^^^^^^^

*(real)* Load event time measured using the Navigation Timinig API for
requests over HTTPS.

Defined as: loadEventEnd - loadEventStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_LOADEVENT);

STREAM_PLAYBACK_KBPS_MOB
^^^^^^^^^^^^^^^^^^^^^^^^

*(real)* Playback bitrate for HTTP streaming on mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_PLAYBACK_KBPS_MOB);

HTTP_NAV_RECEIVE
^^^^^^^^^^^^^^^^

*(real)* Receive time measured using the Navigation Timing API.

Defined as: responseEnd - responseStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_RECEIVE);

SSL_NAV_PAGELOAD
^^^^^^^^^^^^^^^^

*(real)* Total page load time measured using the Navigation Timinig API for
requests over HTTPS.

Defined as: loadEventEnd - navigationStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_PAGELOAD);

HTTP_NAV_LOADEVENT_MOB
^^^^^^^^^^^^^^^^^^^^^^

*(real)* Load event time measured using the Navigation Timinig API on mobile
networks.

Defined as: loadEventEnd - loadEventStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_LOADEVENT_MOB);

STREAM_KBPS_MOB
^^^^^^^^^^^^^^^

*(real)* HTTP streaming throughput on mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_KBPS_MOB);

HTTP_NAV_RECEIVE_MOB
^^^^^^^^^^^^^^^^^^^^

*(real)* Receive time measured using the Navigation Timing API on mobile
networks.

Defined as: responseEnd - responseStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_RECEIVE_MOB);

HTTP_NAV_SEND_MOB
^^^^^^^^^^^^^^^^^

*(real)* Send time measured using the Navigation Timinig API on mobile networks.

Defined as: responseStart - requestStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_SEND_MOB);

HTTP_NAV_CONNECT_MOB
^^^^^^^^^^^^^^^^^^^^

*(real)* Connect time measured using the Navigation Timinig API for mobile
networks.

Defined as: connectEnd - connectStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_CONNECT_MOB);

HTTP_NAV_DNSLOOKUP_MOB
^^^^^^^^^^^^^^^^^^^^^^

*(real)* DNS lookup time measured using the Navigation Timinig API for
mobile networks.

Defined as: domainLookupEnd - domainLookupStart

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_DNSLOOKUP_MOB);

SSL_NAV_LOADEVENT_MOB
^^^^^^^^^^^^^^^^^^^^^

*(real)* Load event time measured using the Navigation Timinig API for
requests over HTTPS on mobile networks.

Defined as: loadEventEnd - loadEventStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_LOADEVENT_MOB);

SSL_NAV_DOM_MOB
^^^^^^^^^^^^^^^

*(real)* DOM load time measured using the Navigation Timinig API for requests
over HTTPS on mobile networks.

Defined as: domComplete - domLoading

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_DOM_MOB);

SSL_NAV_CONNECT
^^^^^^^^^^^^^^^

*(real)* Connect time measured using the Navigation Timinig API for requests
over HTTPS.

Defined as: connectEnd - connectStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_CONNECT);

SSL_NAV_DNSLOOKUP
^^^^^^^^^^^^^^^^^

*(real)* DNS lookup time measured using the Navigation Timinig API for
requests over HTTPS.

Defined as: domainLookupEnd - domainLookupStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_DNSLOOKUP);

SSL_COLD
^^^^^^^^

*(real)* Time to connect and warm any CDN caches for requests over HTTPS.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_COLD);

SSL_RTT
^^^^^^^

*(real)* Response time for requests over HTTPS.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_RTT);

SSL_AVAIL
^^^^^^^^^

*(real)* Percentage of successful visits for requests over HTTPS; returns a
number from 0-100.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_AVAIL);

SSL_CUSTOM
^^^^^^^^^^

*(real)* Time to load a custom probe for requests over HTTPS.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_CUSTOM);

SSL_KBPS
^^^^^^^^

*(real)* Measures throughput time for large objects, generally 100KB, for
requests over HTTPS.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_KBPS);

HTTP_KBPS
^^^^^^^^^

*(real)* Measures throughput time for large objects, generally 100KB

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_KBPS);

SSL_CUSTOM_MOB
^^^^^^^^^^^^^^

*(real)* Time to load a custom probe for requests over HTTPS on mobile
networks.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_CUSTOM_MOB);

SSL_KBPS_MOB
^^^^^^^^^^^^

*(real)* Measures throughput time for large objects, generally 100KB, for
requests over HTTPS on mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::SSL_KBPS_MOB);

STREAM_BUFFER_MOB
^^^^^^^^^^^^^^^^^

*(real)* Buffer events per minute for HTTP streaming on mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_BUFFER_MOB);

STREAM_COLD_MOB
^^^^^^^^^^^^^^^

*(real)* Time to connect and warm any CDN caches for HTTP streaming on
mobile networks.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_COLD_MOB);

STREAM_AVAIL_MOB
^^^^^^^^^^^^^^^^

*(real)* Percentage of successful visits for HTTP streaming on mobile
networks; returns a number from 0-100.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_AVAIL_MOB);

STREAM_KBPS
^^^^^^^^^^^

*(real)* HTTP streaming throughput.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_KBPS);

HTTP_NAV_DOM_MOB
^^^^^^^^^^^^^^^^

*(real)* DOM load time measured using the Navigation Timinig API on mobile
networks.

Defined as: domComplete - domLoading

Example::

     $value = $request->radar(RadarProbeTypes::HTTP_NAV_DOM_MOB);

SSL_NAV_SEND_MOB
^^^^^^^^^^^^^^^^

*(real)* Send time measured using the Navigation Timinig API for requests
over HTTPS on mobile networks.

Defined as: responseStart - requestStart

Example::

     $value = $request->radar(RadarProbeTypes::SSL_NAV_SEND_MOB);

STREAM_COLD
^^^^^^^^^^^

*(real)* Time to connect and warm any CDN caches for HTTP streaming.

Example::

     $value = $request->radar(RadarProbeTypes::STREAM_COLD);

Request
=======

An object implementing the Request interface is passed to the
OpenmixApplication object's service method.

Methods
-------

request($requestProperty)
^^^^^^^^^^^^^^^^^^^^^^^^^


Example::

     $value = $request->request(RequestProperties::HOSTNAME);

radar($radarProbeType)
^^^^^^^^^^^^^^^^^^^^^^


Example::

     $value = $request->radar(RadarProbeTypes::HTTP_RTT);

geo($geoProperty)
^^^^^^^^^^^^^^^^^


Examples::

     $country = $request->geo(GeoProperties::COUNTRY);
     $market = $request->geo(GeoProperties::MARKET);
     $asn = $request->geo(GeoProperties::ASN);

pulse($pulseProperty)
^^^^^^^^^^^^^^^^^^^^^



Examples::

     $dataArray = $request->pulse(PulseProperties::LOAD);

fusion($fusionProperty)
^^^^^^^^^^^^^^^^^^^^^^^


Examples::

     $dataArray = $request->fusion(FusionProperties::GB);

newrelic($newrelicProperty)
^^^^^^^^^^^^^^^^^^^^^^^^^^^



RequestProperties
=================



Constants
---------

HOSTNAME
^^^^^^^^

*(string)* This is the "hostname" of the Openmix app that processed the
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
^^

*(string)* The IP address of the user's nameserver

Example::

     $value = $request->request(RequestProperties::IP);

WORKERID
^^^^^^^^

*(string)* The id of the worker processing the request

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
-------

selectProvider($provider)
^^^^^^^^^^^^^^^^^^^^^^^^^

Called when you have a fixed response profile for a given provider.

Example::

     $response->selectProvider('provider_a');

respond($provider, $cname)
^^^^^^^^^^^^^^^^^^^^^^^^^^

Called when you want to respond with the provider and hostname - equivalent to return "host.name,provider"
Openmix now allows you to respond with an A record instead of CNAME only. To respond back with an A record,
call respond() and provide an IP Address instead of CNAME. 

while $response->respond('example.com') will respond with a CNAME record.

IP Addresses can be in the form of 'a.b.c.d', 'a.b.c', 'a.b', 'a' where a,b,c,d are between  0 and 255 inclusive.

Example::

     $response->respond('provider_a', 'a.example.com');
     $response->respond('provider_a', '1.2.3.4'); will respond back with an A record

setCName($cname)
^^^^^^^^^^^^^^^^

Override the CNAME to return. This method is only effective if called **after**
`$utilities->selectRandom()` or `$response->selectProvider()` are called.

Example::

     $response->setCName('other.example.com');

setTTL($ttl)
^^^^^^^^^^^^

Override the TTL to return.

Example::

     $response->setTTL(100);

setReasonCode($code)
^^^^^^^^^^^^^^^^^^^^

Sets the reason code to one of the values defined by $config->declareReasonCode().

Example::

     $response->setReasonCode('A');

emitSignal($signal, $value, $location)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^


if location==null, the current request location is used

Utilities
=========

An object implementing the Utilities interface is passed to the
OpenmixApplication object's service method.

Methods
-------

selectRandom()
^^^^^^^^^^^^^^

Choose a random provider from the set of all options.

Example::

     $utilities->selectRandom();

