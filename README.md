Pasos a seguir para recuperar el proyecto en local

1- git clone https://github.com/sitovm07/minibiblioteca-Fase1.git
2- composer install
3- cp .env.example .env
4- php artisan key:generate
5- php artisan migrate
6- permisos
7- rellenar la BD, .env y el --seed










![Para realizar esta practica deberemos comenzar realizando un composer create-project donde crearemos nuestro proyecto laravel/laravel biblioteca, posteriormente nos loguearemos en mysql con root y crearemos dentro de el env de muestra aplicacion de biblioteca todas las conexiones con la base de datos arreglando el mismo env con todos los nuevos datos:](capturas/recop1.png) 

![A raiz de todos los cambios que he echo acabo recibiendo muchos problemas sobretodo de permisos y de errores pero finalmente, cambiando el welcome.blade.php que era sobretodo lo que me daba mas problemas, consigo darle el inicio de visibilidad a mi aplicación](capturas/inicio2.png)

![Una vez hecho todo esto, pasamos a modificar el interior de las tablas de usuario añadiendo el campo role](capturas/role1.png)

posteriormente editamos el modelo dentro de app y añadimos en el fillablo el role, una vez hecho eso nos pasamos a la creación del seeder

![Para hacer esto creamos mediante comandos el AdminUserSeeder con php artisan make:seeder y lo rellenamos](capturas/seeder1.png)

una vez hecho todo esto hacemos un config:clear de la base de datos y luego un migrate:fresh --seed


![siguiendo con el apartado tendremos que irnos a la parte de web y desactivar las rutas que nos especifica la practica](capturas/rutas1.png)

![posteriormente rellenamos las migraciones de usuarios](capturas/migrausuario1.png)

![y de libros](capturas/migralibro1.png)

![como siguiente paso añadimos las relaciones tanto como para users como para libros en el apartado de models en app ](capturas/modelusuario1.png)


![despues creamos el middleware de admin, lo rellenamos dentro de app http y luego lo volvemos a poner en bootstrap / app](capturas/adminmiddleware.png)

![despues de esto creamos el maincontroller y el admincontroller para, posteriormente, rellenarlos provisionalmente y configurar sus respectivas rutas](capturas/rutascontroller1.png)

![Siguiendo con la practica configuramos los controllers con sus rules y messages determinados para asegurarnos de que se cumplan las especifidades de los datos guardados en la BD con sus reglas](capturas/configcontroller.png)

despues de esto hacemos los distintos blades que ppide la practica y hacemos el apartado de libro y autor donde metemos los index, create, etc
