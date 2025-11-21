CREATE DATABASE Farmacia;
GO

USE Farmacia;
GO

SET ANSI_NULLS ON
GO
SET QUOTED_IDENTIFIER ON
GO

CREATE TABLE Empleados (
    Id_Empleado INT IDENTITY(1,1) PRIMARY KEY, 
    Nombre VARCHAR(50) NOT NULL,
    Puesto VARCHAR(30) NOT NULL,
    Salario DECIMAL(10,2) NOT NULL,
    Telefono VARCHAR(10) NOT NULL,
    Codigo_Postal VARCHAR(5) NOT NULL,
    Usuario VARCHAR(25) NOT NULL UNIQUE, 
    Contrasena VARCHAR(255) NOT NULL,
    Rol VARCHAR(15) NOT NULL,
    CONSTRAINT CHK_Empleados_Salario CHECK (Salario >= 10000.00)
);
GO

CREATE NONCLUSTERED INDEX IDX_Empleados_Rol ON Empleados (Rol);
GO

CREATE TABLE Clientes (
    Id_Clientes INT IDENTITY(1,1) PRIMARY KEY,
    Nombre VARCHAR(30) NOT NULL,
    Direccion VARCHAR(60) NOT NULL,
    Codigo_Postal VARCHAR(5) NOT NULL,
    Telefono VARCHAR(10) NOT NULL,
    e_mail VARCHAR(50) NOT NULL
);
GO

CREATE TABLE Productos (
    Id_Producto INT IDENTITY(1,1) PRIMARY KEY,
    Nombre VARCHAR(50) NOT NULL,
    Precio DECIMAL(10,2) NOT NULL,
    Codigo_Postal VARCHAR(5) NOT NULL,
    Descripcion VARCHAR(80) NOT NULL,
    Stock INT NOT NULL DEFAULT 0,
    Id_Empleado INT NOT NULL,
    FOREIGN KEY (Id_Empleado) REFERENCES Empleados(Id_Empleado), 
    CONSTRAINT CHK_Productos_Precio CHECK (Precio > 0.00),
    CONSTRAINT CHK_Productos_Stock CHECK (Stock >= 0)
);
GO

CREATE NONCLUSTERED INDEX IDX_Productos_Busqueda ON Productos (Nombre, Precio);
GO

CREATE TABLE Proveedores (
    Id_Proveedor INT IDENTITY(1,1) PRIMARY KEY,
    Nombre VARCHAR(50) NOT NULL,
    e_mail VARCHAR(50) NOT NULL,
    Telefono VARCHAR(10) NOT NULL,
    Direccion VARCHAR(50) NOT NULL,
    CONSTRAINT UQ_Proveedor_Nombre UNIQUE (Nombre)
);
GO

CREATE TABLE Proveedor_Producto (
    Id_Proveedor_Producto INT IDENTITY(1,1) PRIMARY KEY,
    Id_Proveedor INT NOT NULL,
    Id_Producto INT NOT NULL,
    Precio_Compra DECIMAL(10,2),
    FOREIGN KEY (Id_Proveedor) REFERENCES Proveedores(Id_Proveedor),
    FOREIGN KEY (Id_Producto) REFERENCES Productos(Id_Producto),
    CONSTRAINT UQ_Proveedor_Producto UNIQUE (Id_Proveedor, Id_Producto) 
);
GO

CREATE TABLE Ventas (
    Id_Ventas INT IDENTITY(1,1) PRIMARY KEY,
    Id_Clientes INT NOT NULL,
    Id_Empleado INT NOT NULL,
    Fecha DATE NOT NULL,
    Total DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (Id_Clientes) REFERENCES Clientes(Id_Clientes),
    FOREIGN KEY (Id_Empleado) REFERENCES Empleados(Id_Empleado)
);
GO

CREATE TABLE Pagos (
    Id_Pagos INT IDENTITY(1,1) PRIMARY KEY,
    Id_Ventas INT NOT NULL,
    Fecha DATE NOT NULL,
    Metodo_de_Pago VARCHAR(25) NOT NULL,
    Monto DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (Id_Ventas) REFERENCES Ventas(Id_Ventas)
);
GO

CREATE TABLE Detalle_Ventas (
    Id_Detalle INT IDENTITY(1,1) PRIMARY KEY,
    Id_Ventas INT NOT NULL,
    Id_Producto INT NOT NULL,
    Cantidad INT NOT NULL,
    Precio_Unitario DECIMAL(10,2) NOT NULL,
    Subtotal AS (Cantidad * Precio_Unitario) PERSISTED, 
    FOREIGN KEY (Id_Ventas) REFERENCES Ventas(Id_Ventas),
    FOREIGN KEY (Id_Producto) REFERENCES Productos(Id_Producto)
);
GO

DECLARE @ErickHash VARCHAR(255) = '$2y$10$w095HkU8V9L6V3Y8Jt29O.o3Q9L5k/OqYh12E3o7M3p7q/4nJ/2tS'; 

IF NOT EXISTS (SELECT 1 FROM Empleados WHERE Usuario = 'erick')
BEGIN
    INSERT INTO Empleados (Nombre, Puesto, Salario, Telefono, Codigo_Postal, Usuario, Contrasena, Rol) 
    VALUES ('Erick Gonzalez', 'Administrador Principal', 35000.00, '5551234567', '00000', 'erick', @ErickHash, 'admin');
    PRINT 'Usuario Erick insertado.';
END
ELSE
BEGIN
    UPDATE Empleados
    SET Contrasena = @ErickHash
    WHERE Usuario = 'erick';
    PRINT 'Usuario Erick actualizado.';
END
GO


CREATE TRIGGER trg_disminuir_stock_venta
ON Detalle_Ventas
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;
    UPDATE P
    SET P.Stock = P.Stock - I.Cantidad
    FROM Productos P
    INNER JOIN INSERTED I ON P.Id_Producto = I.Id_Producto;
END
GO

CREATE TRIGGER trg_verificar_stock_antes_venta
ON Detalle_Ventas
INSTEAD OF INSERT 
AS
BEGIN
    SET NOCOUNT ON;

    IF EXISTS (
        SELECT 1
        FROM Productos P
        INNER JOIN INSERTED I ON P.Id_Producto = I.Id_Producto
        WHERE P.Stock < I.Cantidad 
    )
    BEGIN
        RAISERROR ('Error: No hay suficiente stock disponible para completar la venta.', 16, 1);
        RETURN 
    END
    ELSE
    BEGIN
        INSERT INTO Detalle_Ventas (Id_Ventas, Id_Producto, Cantidad, Precio_Unitario)
        SELECT Id_Ventas, Id_Producto, Cantidad, Precio_Unitario FROM INSERTED;
    END
END
GO


CREATE PROCEDURE sp_VerificarLogin (
    @Usuario VARCHAR(25)
)
AS
BEGIN
    SET NOCOUNT ON;
    SELECT 
        Id_Empleado, 
        Nombre, 
        Contrasena, 
        Rol
    FROM Empleados
    WHERE Usuario = @Usuario;
END
GO

CREATE PROCEDURE sp_InsertarEmpleado (
    @Nombre VARCHAR(50), @Puesto VARCHAR(30), @Salario DECIMAL(10,2), @Telefono VARCHAR(10), @Codigo_Postal VARCHAR(5),
    @Usuario VARCHAR(25), @Contrasena VARCHAR(255), @Rol VARCHAR(15),
    @Nuevo_Id_Empleado INT OUTPUT
)
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRY
        INSERT INTO Empleados (Nombre, Puesto, Salario, Telefono, Codigo_Postal, Usuario, Contrasena, Rol)
        VALUES (@Nombre, @Puesto, @Salario, @Telefono, @Codigo_Postal, @Usuario, @Contrasena, @Rol);
        
        SET @Nuevo_Id_Empleado = SCOPE_IDENTITY();
        
    END TRY
    BEGIN CATCH
        THROW;
    END CATCH
END
GO

CREATE PROCEDURE sp_RegistrarVentaCompleta (
    @Id_Clientes INT, @Id_Empleado INT,
    @Metodo_de_Pago VARCHAR(25), 
    @Monto_Total_Venta DECIMAL(10,2), @Monto_Pagado DECIMAL(10,2),
    @Nuevo_Id_Ventas INT OUTPUT
)
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRANSACTION
    
    BEGIN TRY
        INSERT INTO Ventas (Id_Clientes, Id_Empleado, Fecha, Total)
        VALUES (@Id_Clientes, @Id_Empleado, GETDATE(), @Monto_Total_Venta)

        SET @Nuevo_Id_Ventas = SCOPE_IDENTITY();

        INSERT INTO Pagos (Id_Ventas, Fecha, Metodo_de_Pago, Monto)
        VALUES (@Nuevo_Id_Ventas, GETDATE(), @Metodo_de_Pago, @Monto_Pagado);
        
        COMMIT TRANSACTION
        
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION; 

        RAISERROR ('Fallo en la Transacción de Venta. Verifique datos de pago y existencia.', 16, 1);
    END CATCH
END
GO

CREATE PROCEDURE sp_ListarInventario
AS
BEGIN
    SET NOCOUNT ON;
    
    SELECT 
        P.Id_Producto, P.Nombre AS Producto_Nombre, P.Precio, P.Descripcion, P.Stock,
        E.Nombre AS Empleado_Registro
    FROM Productos P
    INNER JOIN Empleados E ON P.Id_Empleado = E.Id_Empleado
    ORDER BY P.Nombre;
END
GO

CREATE PROCEDURE sp_BuscarProducto (
    @Busqueda_Nombre VARCHAR(50)
)
AS
BEGIN
    SET NOCOUNT ON;
    
    SET @Busqueda_Nombre = '%' + @Busqueda_Nombre + '%';
    
    SELECT 
        Id_Producto, Nombre, Precio, Stock
    FROM Productos
    WHERE Nombre LIKE @Busqueda_Nombre
    ORDER BY Nombre;
END
GO

CREATE PROCEDURE sp_InsertarProveedorYRelacion (
    @Nombre VARCHAR(50), 
    @Email VARCHAR(50), 
    @Telefono VARCHAR(10), 
    @Direccion VARCHAR(50), 
    @Id_Producto INT
)
AS
BEGIN
    SET NOCOUNT ON;

    BEGIN TRANSACTION
    
    BEGIN TRY

        INSERT INTO Proveedores (Nombre, e_mail, Telefono, Direccion)
        VALUES (@Nombre, @Email, @Telefono, @Direccion);
        
        DECLARE @NuevoIdProveedor INT = SCOPE_IDENTITY(); 
        INSERT INTO Proveedor_Producto (Id_Proveedor, Id_Producto) 
        VALUES (@NuevoIdProveedor, @Id_Producto); 
        
        COMMIT TRANSACTION
        
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION;
        
        DECLARE @ErrorNumber INT = ERROR_NUMBER();
        
        IF @ErrorNumber = 2627 OR @ErrorNumber = 2601 
        BEGIN

            IF ERROR_MESSAGE() LIKE '%UQ_Proveedor_Nombre%'
                RAISERROR ('Error: El nombre del proveedor ya está registrado.', 16, 1);
            ELSE IF ERROR_MESSAGE() LIKE '%UQ_Proveedor_Producto%'
                RAISERROR ('Error: El proveedor ya ofrece este producto.', 16, 1);
            ELSE
                RAISERROR ('Error de integridad de clave duplicada.', 16, 1);
        END
        ELSE
        BEGIN

            RAISERROR ('Error inesperado al registrar el proveedor. Operación revertida.', 16, 1);
        END
    END CATCH
END
GO


CREATE VIEW vw_InventarioDetallado AS
SELECT
    P.Id_Producto,
    P.Nombre AS NombreProducto,
    P.Stock,
    P.Precio,
    E.Nombre AS NombreEmpleado,
    E.Puesto AS PuestoEmpleado
FROM Productos P
INNER JOIN Empleados E ON P.Id_Empleado = E.Id_Empleado;
GO

CREATE VIEW vw_ResumenVentasCliente AS
SELECT
    C.Id_Clientes,
    C.Nombre AS NombreCliente,
    COUNT(V.Id_Ventas) AS TotalVentas,
    SUM(V.Total) AS MontoTotalGastado
FROM Clientes C
LEFT JOIN Ventas V ON C.Id_Clientes = V.Id_Clientes
GROUP BY C.Id_Clientes, C.Nombre;
GO

CREATE VIEW vw_ProductosBajoStock AS
SELECT
    Id_Producto,
    Nombre,
    Stock
FROM Productos
WHERE Stock < 10;
GO

CREATE VIEW vw_ProveedoresPorProducto AS
SELECT
    P.Nombre AS Producto,
    P.Descripcion AS DetalleProducto,
    PR.Nombre AS NombreProveedor,
    PR.Telefono AS ContactoProveedor,
    PP.Precio_Compra
FROM Productos P
INNER JOIN Proveedor_Producto PP ON P.Id_Producto = PP.Id_Producto
INNER JOIN Proveedores PR ON PP.Id_Proveedor = PR.Id_Proveedor;
GO

CREATE PROCEDURE sp_ActualizarCliente (
    @Id_Cliente INT,
    @Nombre VARCHAR(30),
    @Direccion VARCHAR(60),
    @Telefono VARCHAR(10)
)
AS
BEGIN
    UPDATE Clientes
    SET 
        Nombre = @Nombre,
        Direccion = @Direccion,
        Telefono = @Telefono
    WHERE Id_Clientes = @Id_Cliente;
END
GO

CREATE PROCEDURE sp_EliminarCliente (
    @Id_Cliente INT
)
AS
BEGIN

    DELETE FROM Clientes
    WHERE Id_Clientes = @Id_Cliente;
END
GO





ALTER PROCEDURE [dbo].[sp_RegistrarVentaCompleta] (
    @Id_Clientes INT, @Id_Empleado INT, @Fecha DATE, @Metodo_de_Pago VARCHAR(25), 
    @Monto_Total_Venta DECIMAL(10,2), @Monto_Pagado DECIMAL(10,2),
    @Nuevo_Id_Ventas INT OUTPUT
)
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRANSACTION
    
    BEGIN TRY

        SELECT 1/0; 

        INSERT INTO Ventas (Id_Clientes, Id_Empleado, Fecha, Total)
        VALUES (@Id_Clientes, @Id_Empleado, @Fecha, @Monto_Total_Venta);

        SET @Nuevo_Id_Ventas = SCOPE_IDENTITY();

        INSERT INTO Pagos (Id_Ventas, Fecha, Metodo_de_Pago, Monto)
        VALUES (@Nuevo_Id_Ventas, @Fecha, @Metodo_de_Pago, @Monto_Pagado);
        
        COMMIT TRANSACTION
        
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION; 


        RAISERROR ('Fallo en la Transacción de Venta. Verifique datos de pago y existencia.', 16, 1);
    END CATCH
END
GO

DECLARE @IdVentaGenerada INT;
DECLARE @Total DECIMAL(10,2) = 50.00;

EXEC [dbo].[sp_RegistrarVentaCompleta]
    @Id_Clientes = 1,
    @Id_Empleado = 1,
    @Fecha = '2025-11-03',
    @Metodo_de_Pago = 'Tarjeta',
    @Monto_Total_Venta = @Total,
    @Monto_Pagado = @Total,
    @Nuevo_Id_Ventas = @IdVentaGenerada OUTPUT;

SELECT 'ID generada:', @IdVentaGenerada;
GO

SELECT * FROM Ventas


PRINT '--- Stock Antes de la Venta ---';
SELECT Stock AS Stock_Inicial FROM Productos WHERE Id_Producto = 1;
GO

INSERT INTO Ventas (Id_Clientes, Id_Empleado, Fecha, Total) 
VALUES (1, 1, GETDATE(), 50.00); 

DECLARE @IdVenta INT = SCOPE_IDENTITY(); 

INSERT INTO Detalle_Ventas (Id_Ventas, Id_Producto, Cantidad, Precio_Unitario)
VALUES (@IdVenta, 1, 5, 10.00); 
GO


PRINT '--- Stock Después de la Venta ---';
SELECT Stock AS Stock_Final FROM Productos WHERE Id_Producto = 1;
GO


DECLARE @NuevoHash VARCHAR(255) = '$2y$10$rI9UQg68lSb044xj6GmMbesZybbk4MKHqEhJRkozWCmekXVJHePhK'; 

UPDATE Empleados
SET Contrasena = @NuevoHash
WHERE Usuario = 'erick';
GO

EXEC sp_InsertarProveedorYRelacion 
    @Nombre = 'Nuevo Proveedor Test',
    @Email = 'test@example.com',
    @Telefono = '5551234567',
    @Direccion = 'Calle Falsa',
    @Id_Producto = 1, -- Usa una ID que sabes que existe, ej. 1
    @Precio_Compra = 15.00;
GO

SELECT * FROM Proveedores

EXEC sp_InsertarProveedorYRelacion 
    @Nombre = 'PruebaManual', 
    @Email = 'manual@test.com',
    @Telefono = '1234567890',
    @Direccion = 'Calle Test',
    @Id_Producto = 1, -- Usa la ID de Paracetamol
    @Precio_Compra = 10.00;
GO

ALTER PROCEDURE [dbo].[sp_RegistrarVentaCompleta] (
    @Id_Clientes INT, 
    @Id_Empleado INT, 
    @Metodo_de_Pago VARCHAR(25), 
    @Monto_Total_Venta DECIMAL(10,2), 
    @Monto_Pagado DECIMAL(10,2),
    @Nuevo_Id_Ventas INT OUTPUT
)
AS
BEGIN
    SET NOCOUNT ON;
    
    BEGIN TRANSACTION
    
    BEGIN TRY
        INSERT INTO Ventas (Id_Clientes, Id_Empleado, Fecha, Total)
        VALUES (@Id_Clientes, @Id_Empleado, GETDATE(), @Monto_Total_Venta);

        SET @Nuevo_Id_Ventas = SCOPE_IDENTITY();

        INSERT INTO Pagos (Id_Ventas, Fecha, Metodo_de_Pago, Monto)
        VALUES (@Nuevo_Id_Ventas, GETDATE(), @Metodo_de_Pago, @Monto_Pagado);
        
        COMMIT TRANSACTION
        
    END TRY
    BEGIN CATCH
        IF @@TRANCOUNT > 0
            ROLLBACK TRANSACTION; 

        RAISERROR ('Fallo en la Transacción de Venta. Verifique datos de pago y existencia.', 16, 1);
    END CATCH
END
GO

ALTER PROCEDURE sp_VerificarLogin (
    @Usuario_Ingresado VARCHAR(25)
)
AS
BEGIN
    SET NOCOUNT ON;
    SELECT 
        Id_Empleado, 
        Usuario, 
        Contrasena, 
        Rol
    FROM 
        Empleados
    WHERE 
        Usuario = @Usuario_Ingresado; 
END
GO