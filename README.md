# Address Book Application

This is a simple address book application built with Laravel and Vue.js. It includes a web application and a RESTful API for managing addresses.

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js & npm
- MySQL

## Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/AddressBookApp.git
   cd AddressBookApp
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Install JavaScript dependencies:**
   ```bash
   npm install
   ```

4. **Create a copy of the `.env` file:**
   ```bash
   cp .env.example .env
   ```

5. **Generate an application key:**
   ```bash
   php artisan key:generate
   ```

6. **Configure your database in the `.env` file:**
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=address_book
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Run the database migrations:**
   ```bash
   php artisan migrate
   ```

8. **Compile assets:**
   ```bash
   npm run dev
   ```

9. **Start the development server:**
   ```bash
   php artisan serve
   ```

## API

The API is available at `/api`.

### Authentication

- `POST /api/auth/register`: Register a new user.
- `POST /api/auth/login`: Login and get a JWT token.
- `POST /api/auth/logout`: Logout the user.
- `POST /api/auth/refresh`: Refresh the JWT token.
- `POST /api/auth/me`: Get the authenticated user's information.

### Addresses

- `GET /api/addresses`: Get all addresses for the authenticated user.
- `POST /api/addresses`: Create a new address.
- `GET /api/addresses/{address}`: Get a specific address.
- `PATCH /api/addresses/{address}`: Update an address.
- `DELETE /api/addresses/{address}`: Delete an address.
- `PATCH /api/addresses/{address}/set-default-from`: Set an address as the default "from" address.
- `PATCH /api/addresses/{address}/set-default-to`: Set an address as the default "to" address.

### API Client

A simple API client is available in `api_client.php`. You can run it from the command line:
```bash
php api_client.php
```

## API Documentation (Postman)

You can import the following Postman collection to test the API.

```json
{
	"info": {
		"_postman_id": "a1b2c3d4-e5f6-g7h8-i9j0-k1l2m3n4o5p6",
		"name": "Address Book API",
		"schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
	},
	"item": [
		{
			"name": "Auth",
			"item": [
				{
					"name": "Register",
					"request": {
						"method": "POST",
						"header": [],
						"body": {
							"mode": "raw",
							"raw": "{\n    \"name\": \"Test User\",\n    \"email\": \"test@example.com\",\n    \"password\": \"password\",\n    \"password_confirmation\": \"password\"\n}",
							"options": {
								"raw": {
									"language": "json"
								}
							}
						},
						"url": {
							"raw": "{{baseUrl}}/auth/register",
							"host": [
								"{{baseUrl}}"
							],
							"path": [
								"auth",
								"register"
							]
						}
					},
					"response": []
				},
				{
					"name": "Login",
					"request": {
						"method": "POST",
						"header": [],
						"body": {
							"mode": "raw",
							"raw": "{\n    \"email\": \"test@example.com\",\n    \"password\": \"password\"\n}",
							"options": {
								"raw": {
									"language": "json"
								}
							}
						},
						"url": {
							"raw": "{{baseUrl}}/auth/login",
							"host": [
								"{{baseUrl}}"
							],
							"path": [
								"auth",
								"login"
							]
						}
					},
					"response": []
				}
			]
		},
		{
			"name": "Addresses",
			"item": [
				{
					"name": "Get Addresses",
					"request": {
						"auth": {
							"type": "bearer",
							"bearer": [
								{
									"key": "token",
									"value": "{{token}}",
									"type": "string"
								}
							]
						},
						"method": "GET",
						"header": [],
						"url": {
							"raw": "{{baseUrl}}/addresses",
							"host": [
								"{{baseUrl}}"
							],
							"path": [
								"addresses"
							]
						}
					},
					"response": []
				}
			]
		}
	],
	"variable": [
		{
			"key": "baseUrl",
			"value": "http://localhost:8000/api"
		},
		{
			"key": "token",
			"value": ""
		}
	]
}
