# simple-php-container

An example for running a PHP app using Docker.

## Setup

1. Build the image.

```bash
docker build -t simple-php .
```

2. Run a container from the newly built image.

```bash
docker run -v ./src:/var/www/html -p 8000:80 --name simple-php simple-php
```

3. Open a browser and visit http://localhost:8000/.

4. To check the running containers, use the `docker ps` command.

5. To stop the running container, press `Ctrl + C` use the command below:

```bash
docker container stop simple-php
```

6. To start the container, use the command:

```bash
docker container start simple-php
```
