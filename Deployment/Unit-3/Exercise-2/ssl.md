# SSL
> Álvaro Fernández Barrero, 2º DAW BIL

In order to be able to use HTTPS in our web pages, we need to generate and use a certification that, for the moment, will be a little unofficial.

Firstly, we will install the ssl:

```sh
sudo apt update & sudo apt upgrade -y
sudo apt install opensl -y
```

![Installing ssl](./images/install_ssl.png)

Secondly, we require the apache's ssl module to be enabled. Thus, we must run the command:

```sh
sudo a2enmod ssl
```

![](./images/a2enmod.png)

Now, we can use the following command to generate the certification in, in this case, apache.

```sh
sudo ioenssl req -x509 -nodes -days 365 -newkey rsa:2048 \
-keyout /etc/apache2/ssl/web.daw.local.key \
-out /etc/apache2/ssl/web.daw.local.key \
-subj "/CN=web.daw.local/O=IES Francisco Ayala/OU=DAW AFB" \
-addext "subjectAltName=DNS:web.daw.local"
```

![Generating certification](./images/openssl.png)
