# Pizzastatus

This is a small project to practice using WebSockets with Laravel Reverb.

The project does not include authentication or complex systems; it simply features an `Order` model and a mechanism to update its status.

## ✅ Features

- A custom console command is developed to simulate changes in states. (app/Console/Commands/ChangeStatusOrderCommand.php)
- Laravel's event system (Broadcast) is used to emit real-time updates. (app/Events/OrderUpdated.php)
- A Livewire component is created that listens to the public channel `my-channel-orders` to automatically update the interface without needing to refresh the page. (app/Livewire/OrderStatus.php)
- Run the Laravel WebSockets server using the command `php artisan reverb:start --debug`, allowing you to observe how events propagate and instantly update the component in the browser.

## ⚙️ Tech Stack

- PHP 8.2
- Laravel 12.0
- SqLite
- Livewire 3.6
- Laravel Reverb 1.0
-

## 💾 Installation

Install and run

1. Clone and move to folder
```bash
$ git clone git@github.com:abrahamuchos/pizza-status-practice.git
$ cd pizza-status-practice
```

2. Install dependencies
```bash
$  composer install
```

3. Create a copy of the `.env.example` file and rename it to `.env`. Next, configure the necessary environment variables.


4. Generate an application key by running `php artisan key:generate`.


5. Run `php artisan migrate` to create the database tables.


6. Run `composer dev`  to start the Laravel development server.


7. Run `php artisan reverb:start --debug ` to launch WebSocket (debug mode).


8. Run `php artisan change-status-order` to create and update order status.


## 📄 Docs

This is a practice following the video of
[Crea aplicaciones en tiempo real con Laravel Reverb, Livewire y Laravel - El Rincon de Isma Youtube](https://www.youtube.com/watch?v=46Y8ORWDtRU)
<br/>

## 📷 Screenshot

Execute composer command to create a new order or change status.
<br/>
<img src="docs/screenshots/Screen Shot 2026-08-03 at 18.28.06.png" width="600"/>
<br/>
When status order change the UI change without recharge page.
<br/>
<img src="docs/screenshots/Screen Shot 2026-08-03 at 18.28.18.png" width="600"/>
<br/>
WebSocket server is running.
<br/>
<img src="docs/screenshots/Screen Shot 2026-08-03 at 18.28.34.png" width="700"/>


## 🧑‍💻 Authors

- [Portfolio - Abrahamuchos](https://abrahamuchos.onrender.com/)
- [@abrahamuchos](https://github.com/abrahamuchos)
- [Contact mail](mailto:abrahmuchos@gmail.com)


## 📄 License

[MIT](https://choosealicense.com/licenses/mit/)
