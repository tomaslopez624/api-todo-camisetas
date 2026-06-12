Clonar el repositorio 
  
   git clone [https://github.com/TU-USUARIO/api-todo-camisetas.git](https://github.com/TU-USUARIO/api-todo-camisetas.git)
   cd api-todo-camisetas
   
**php -S localhost:8000 index.php**

   
GET /camisetas - Lista todo el inventario de camisetas.

POST /camisetas - Crea un nuevo registro de camiseta.

POST /clientes - Registra un nuevo cliente B2B.

GET /clientes/{id}/camisetas - Lista las camisetas asociadas a un cliente.

GET /camisetas/{camiseta_id}/precio-final/{cliente_id} - Calcula el precio 
con descuento según la categoría del cliente 

En la raíz del proyecto se incluye el archivo TodoCamisetas_Postman.json. 
Puede importarlo directamente en su cliente de Postman para probar todos 
los servicios con ejemplos reales de peticiones y respuestas.
