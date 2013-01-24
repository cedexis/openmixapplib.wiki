# Softlayer Integration

This document refers to this [Openmix app](https://github.com/cedexis/openmixapplib/tree/master/apps/apm-softlayer)

In this example, we will be using the current Network status to allow OpenMix to switch between hosts on an hourly compute instance. In a "real world" case you might want to interact with bare metal or more permanent instances, please refer to [Softlayer's public API](http://sldn.softlayer.com/reference/services/) for more details.

Softlayer exposes the status of the primary network component of your virtual server via their REST API:
 
	curl -u username:api_key https://api.softlayer.com/rest/v3/SoftLayer_Virtual_Guest/xxxxx/PrimaryNetworkComponent.json

	{
    	"createDate": "2013-01-23T15:37:36-08:00",
	    "guestId": xxxxx,
	    "id": 999427,
	    "macAddress": "06:9f:43:04:ec:62",
	    "maxSpeed": 10,
	    "modifyDate": "2013-01-23T15:37:58-08:00",
	    "name": "eth",
	    "networkId": 783589,
	    "port": 1,
	    "speed": 10,
	    "status": "ACTIVE",
	    "uuid": "fcca96ec-b79c-9ba4-f752-310dd7debc36",
	    "primaryIpAddress": "xx.xx.xxx.xx"
	}
	
We're going to write our OpenMix app based on the "status" variable. If it is set as anything other than ACTIVE, we will remove the provider from the available providers.   

Let's get started!

### Assumptions

* You have a Softlayer Account
* You have at least 2 servers provisioned
* You have setup a user and granted the necessary permissions to access those servers
* You have granted this user API access and got an API key

### Getting started

1. Open a browser to the [Cedexis Portal](https://portal.cedexis.com/)

2. Browse to Customer Portal > Openmix > [Applications](https://portal.cedexis.com/application/list.html)

3. Create Application > PHP

5. Upload this [OpenmixApplication.php](https://github.com/cedexis/openmixapplib/blob/master/apps/apm-softlayer/app/OpenmixApplication.php) as a new Application

6. Create a Custom platform with an alias of "softlayer_a" with Sonar Load configured to a URL similar to (Note: the basic auth credentials username and api_key are passed in the URL)

		https://username:api_key@api.softlayer.com/rest/v3/SoftLayer_Virtual_Guest/xxxxx/PrimaryNetworkComponent.json
		
7. Create a Custom platform with an alias of "softlayer_b". It is just a placeholder for the other choice.

5. Using the CNAME corresponding to your openmix app, open a new terminal, get a steady stream of DNS requests to the app by running:

		watch -n 1 dig +short __your_openmix_cname__.cdx.cedexis.net
		
9. Watch Openmix switch randomly between softlayer_a and softlayer_b in your terminal window

10. Now, for testing, shutdown the primary network component for softlayer_a by sending this request (Note: replace the server guest id by the corresponding value):

		curl -u username:api_key https://api.softlayer.com/rest/v3/SoftLayer_Virtual_Guest/xxxxx/shutdownPublicPort.json

11. Depending on the Sonar refresh rate you have setup in step 6, you should see in your terminal the Openmix decisions switch to softlayer_b exclusively. 

12. Turn the network back on of softlayer_a by issueing this request:

		curl -u username:api_key https://api.softlayer.com/rest/v3/SoftLayer_Virtual_Guest/xxxxx/activatePublicPort.json
		
13. Watch the traffic come back to round robin and distributed to both softlayer_a and softlayer_b

12. To get a visual of how the decision were being made in this example, we can look at the [Openmix Decisions Dashboard](https://portal.cedexis.com/dashboard/openmix/decisions.html).
