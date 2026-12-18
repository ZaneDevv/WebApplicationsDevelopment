# NGINX
> Álvaro Fernández Barrero, 2º DAW BIL

Nginx *(engine x)* is a HTTP web server like apache2, but they have indeed their differences. To start off, apache only allows one client at a time whereas nginx uses several processes and an asyncronous programming allowing multiple clients connect at the same time; On top, ngix requires less memory and CPU usage than apache thanks to how it is made.

## Reverse proxy

A reverse proxy is an intermediary server that sits between clients (like web browsers) and backend servers. It forwards client requests to the appropriate server and returns the server’s response to the client, acting as a single entry point for all incoming traffic.

## Installation

To install nginx, we simply must run the command:

```sh
sudo apt install nginx -y
```

And, to check if the installation succeed and we already have the service on our device:

```sh
nginx -v
```

Now we run the following command to see the ports 

```sh
sudo ss -tlpn | grep -E '80|:8080'
```

![Checking ports](./images/ports.png)

Furthermore, in the file /etc/nginx/sites-available/default, we will see something like:

```
server {
    listen 80 default_server;
    listen [::]:80 default_server;
}
```

By reading it, we can understand that this part is reading the port 80. Hence, we can modify it to make the server read another port. In my case, I will listen to the port 8080.

![Changing the port to listen](./images/listen_to_port.png)

Now, we must verify if the configuration was properly set by running the command:

```sh
sudo nginx -t
```

![Verifying configuration](./images/verify.png)

Then, let us restart the service.

```sh
sudo systemctl restart nginx
sudo systemctl status nginx
```

![Restarting NGINX](./images/restart_nginx.png)

Now we can finally go back to our machine and access to the desired page:

![Checking page](./images/result_nginx.png)
