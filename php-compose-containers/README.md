# php-compose-containers

Implementation of Docker Compose for PHP.

## Setup

1. Build the images defined in the compose file.

```bash
docker compose build
```

2. Start the containers.

```bash
docker compose up
```

or

```bash
docker compose start
```

3. Open a browser and visit http://localhost:8000/.

4. To check the running containers, use the `docker ps` command.

5. To stop the running container, press `Ctrl + C` use the command below:

```bash
docker compose down
```

or

```bash
docker compose stop
```
