![Para realizar esta practica deberemos comenzar realizando un composer create-project donde crearemos nuestro proyecto laravel/laravel biblioteca, posteriormente nos loguearemos en mysql con root y crearemos dentro de el env de muestra aplicacion de biblioteca todas las conexiones con la base de datos arreglando el mismo env con todos los nuevos datos:](recop1.png) 

![A raiz de todos los cambios que he echo acabo recibiendo muchos problemas sobretodo de permisos y de errores pero finalmente, cambiando el welcome.blade.php que era sobretodo lo que me daba mas problemas, consigo darle el inicio de visibilidad a mi aplicación](inicio2.png)

![Una vez hecho todo esto, pasamos a modificar el interior de las tablas de usuario añadiendo el campo role](role1.png)

posteriormente editamos el modelo dentro de app y añadimos en el fillablo el role, una vez hecho eso nos pasamos a la creación del seeder

![Para hacer esto creamos mediante comandos el AdminUserSeeder con php artisan make:seeder y lo rellenamos](seeder1.png)

una vez hecho todo esto hacemos un config:clear de la base de datos y luego un migrate:fresh --seed


![siguiendo con el apartado tendremos que irnos a la parte de web y desactivar las rutas que nos especifica la practica](rutas1.php)

![posteriormente rellenamos las migraciones de usuarios](migrausuario1.png)

![y de libros](migralibro1.png)

![como siguiente paso añadimos las relaciones tanto como para users como para libros en el apartado de models en app ](modelusuario1.png)


![despues creamos el middleware de admin, lo rellenamos dentro de app http y luego lo volvemos a poner en bootstrap / app](adminmiddleware.png)

![despues de esto creamos el maincontroller y el admincontroller para, posteriormente, rellenarlos provisionalmente y configurar sus respectivas rutas](rutascontroller1.png)

![Siguiendo con la practica configuramos los controllers con sus rules y messages determinados para asegurarnos de que se cumplan las especifidades de los datos guardados en la BD con sus reglas](configcontroller.png)

despues de esto hacemos los distintos blades que ppide la practica y hacemos el apartado de libro y autor donde metemos los index, create, etc
