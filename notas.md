BACKEND:
<!-- 1. Dejar los controllers mas limpios, se necesitan usar servicios que hagan exactamente lo mismo que se hace en este momento dentro de los métodos per por separados para ellos tengo que crear una carpeta Service dentro de src. Estas tienens que contener exactamente todo el CRUD de la entidades. -->

<!-- 2. Tengo que implementar en el modelo SCOPES para no repetirlo dentro de los controladores. Un scope nos servirá para ya tener creda la query y luego solo tener que usarla. -->

<!-- 3. Dentro del modelo tambien tendrán que existir Helpers para luego no incluirlos dentro de los controladores. Debeían exisitir helpers que indiquen si una entidad en ese momento es 'isAlumno', 'isProfesor' o 'isSala'.  -->

<!-- 4. Replantear el uso de relaciones dentro de los modelos, de esta manera tendríamos funcionando la regla de validación exists. Esto quitaría el tener que crear funciones que verifiquen si existe o no dicha entidad. 
    [--Esta parte no la implemento por que solo añadiría complejidad, en nuestros modelos ya tenemos embebidos información relevante para poder consultar informacion, por ejemplo en registros ya mantenemeos informacion haciendo referencia a los id de sala y profesores que es la que necesita realmente el modelo, añadir relacions hasMany o belongsto le empezaría a quitar el sentido a la bbdd nosql]

5. Hay que separar los resources por tipo de Entidad -> Entidad, Registro o Log y crear una collection personalizada que acompañe a los resource. 
    [No hace falta crear una collection en especifico para cada uno de ellos si realmente no cambia la manera en la que queremos mostrar la información. Si existiera un caso en el que quisieramos cambiar la manera de mostrar la información de nuestra si sería bueno implementarlo pero de momento solo añade ruido] -->

<!-- 6. Para un Log lo unico que se debería tener es el GetAll para listar todos los logs registrados, la creacion se implementará al realiza una accion dentro de las otras entidades como esta hasta ahora. El resource no debería mostrar el update_at por que un log no se modifica en nigun momento, tiene el snapshot del momento de su creación pero el usuario ni el administrador deberían tocas esa info. -->

<!-- 7. Elegir el tipo de autenticación correcto:
 - Api tokens: Es para SPA's, no necesita un dominio compartido, el usuario pide un token el cual se utiliza en cada petición -> Bearer Token, no deja usar abilities, y scopes para cada token.
 - Autenticación SPA (la que esta ahora mismo): Para SPA's que comparten el mismo dominio base con la api. Para nosotros funciona por que siempre usamos http://localhost:9000/ o http://192.168.1.45:9000/ que en local siempre se toma como compartido. Usa cookies de sesión web guard y necesita CSRF. El frontend no maneja los tokens, sanctum se encarga de la gestión.

    [La autenticación se quedará de esta manera, usando web cookies de forma simple ya que nosotros estamos trabajando siempre bajo el mismo dominio locahost] -->

8.  Revisar los mensajes que llegan a la hora de completar el form y recibir una respuesta tanto válida como negativa. Algunos de ellos necesitan mensajes personalizados por que la extensión de Laravel Lang traduce los mensajes de manera literal lo que no corresponde que el mensaje que se quiere recibir realmente. 

9.  Sería bueno empezar a implementar softdeletes pues se asemeja más a la realidad. Un elemento de nuestra BBDD no se debería eliminar por completo, debería tener una eliminación parcial que nos permite poder volver a restaurar esa información o por lo menos tener acceso a parte de el.
    
<!-- 10. Verificar la diferencia entre Observers y eventos y listeners. Decidir cual es la que mas conviene para la creación de los logs e implementarla segun lo decidido. Finalmente este cambio deberia unicamente ajustarse a la forma en la capturamos un cambio dentro de nuestra aplicación en el frontend no deberían haber cambios. Para los logs vamos a querer capturar tanto la creacion, actualizacion y eliminación de una entidad general como también deberiamos implementar la captura del momento en el que un usuario accede correctamente, se le niega una conexión o se desconecta. -->
Se implementan Observers para las acciones basicas store, update, delete y listeners para acciones mas específicas como login ok, logout o fallido.

11. Ampliar la información de las entidades siempre y cuando no afecte a la lógica ya implementada. De ser así hay que documentar esa sección de vuelta.

12. Tocará revisar tambien las rutas ya que estas deberian estar protegidas o con prefijos auth para mejorar la claridad de los endpoints.

13. 



En el frontend:
Habrá que aplicar las configuraciones segun el tipo de autenticación que hayamos definido en el backend.

En el caso de que se quede Sanctum SPA con cookies faltará limpiar la parte del código encargada de configurar y conectar con el backend.

Revisar que la parte del Common Form (Entity Form) funciona sin problemas si voy agregando mas campos, pero no los normales, habría que probar con checkbox u otro tipo de inputs para validar que realmente este form completaría cualquier tipo de entidad en el caso de querer llevarlos a otras aplicaciones.

Revisar de que manera ponder un Debounce time a la hora de usar los botones dentro de nuestra app. No deberían permitir hacer spam de una misma accion mas de una vez para que el funcionamiento se correcto.
