# Pastas Elena - Contexto del proyecto

## Resumen
- **Stack:** Laravel 13 (PHP 8.3+), Breeze (Blade + Alpine), Spatie Permission, Pest, SQLite.
- **Dominio:** negocio familiar gastronómico (rotisería, pastas caseras, merienda/bebidas).
- **Objetivo:** gestionar usuarios, clientes, rubros, productos, pedidos y ventas.

## Decisiones confirmadas
- **Roles:** `admin` gestiona todo. `owner` (dueño) puede gestionar catálogo y también cargar pedidos/ventas. `user` (empleado) carga pedidos y realiza ventas.
- **Clientes:** se permite pedido “Consumidor Final” (sin ficha obligatoria de cliente registrado).
- **Estados de pedido:** `pending`, `in_preparation`, `delivered`, `confirmed` (confirmado = venta), `cancelled`.
- **Venta/Pago:** se registra al confirmar la venta. Métodos: `cash` (efectivo), `transfer` (transferencia), `due` (debe/crédito), `mixed` (mixto/parcial). Soporta pago parcial/mixto.
- **Envío:** costo manual. Dirección y detalles de entrega se guardan en el pedido.
- **Stock:** sin control de stock en v1.
- **Idioma técnico:** código/BD en inglés; etiquetas UI en español.
- **Borrado:** soft deletes en entidades de negocio.
- **Histórico de precios:** `order_items` guarda snapshot de `product_name` y `unit_price`.

## Modelo de datos (plan)
- **users** (Breeze) + Spatie roles/permissions.
- **rubros**: name, slug, description, is_active, soft deletes.
- **products**: rubro_id, name, description, price (decimal), is_active, soft deletes.
- **clients**: name, phone, email, address, notes, soft deletes (nullable para uso general; pedidos pueden ser consumidor final).
- **orders**: client_id nullable, user_id, order_type(pickup/delivery), status, delivery_address, delivery_notes, delivery_fee, subtotal, total, confirmed_at, cancelled_at, notes, soft deletes.
- **order_items**: order_id, product_id nullable, product_name, unit_price, quantity, subtotal.
- **sales**: order_id unique, user_id, total, payment_status, payment_method, amount_paid, amount_due, notes, sold_at.
- **sale_payments** (para mixto/parcial): sale_id, method, amount.

## Estado actual
- [x] Laravel instalado
- [x] Breeze instalado (Blade + Alpine)
- [x] Spatie Permission instalado (migración publicada)
- [x] HasRoles en User
- [x] Seeder de roles/permisos/admin
- [x] Migraciones/modelos de dominio
- [x] CRUD Rubros
- [x] CRUD Productos (con código de barras opcional)
- [x] CRUD Clientes
- [x] Pedidos (crear/editar/ver/listar/cambiar estado)
- [x] Confirmación de pedido -> Venta (con pago)
- [x] Soft deletes
- [x] Carga de pedidos estilo POS (búsqueda por nombre/código de barras)
- [x] Cambio rápido de estado de pedido desde el detalle (click)
- [x] Ticket/comprobante imprimible de venta (PASTAS ELENA)
- [ ] Tests completos / pulido UI adicional

## Pasos realizados
- 2026-12-16: Relevamiento inicial del proyecto. Confirmación de requerimientos con el usuario.
- 2026-12-16: Creación de documento de contexto. Inicio de implementación base (roles, dominio, CRUDs, pedidos/ventas).
- 2026-12-16: Ajustes UX pedidos: se agregó `barcode` a productos (migración + formularios + búsqueda), carga de pedidos estilo POS (buscar por nombre/código de barras y agregar con click/Enter), y cambio de estado desde detalle con un click (Pendiente -> En preparación -> Entregado -> Cancelado; cancelado pide confirmación).
- 2026-12-18: Se agregó ticket/comprobante imprimible de venta (`/sales/{sale}/ticket`) con titular PASTAS ELENA, detalle de productos/precios/total, vendedor y pie "Gracias por su compra". Se agregaron botones de impresión en detalle de venta y pedido confirmado.

## Pendientes / próximos pasos
- Ajustar UI/UX de carga de pedido (selector dinámico de items).
- Agregar más tests feature de autorización y flujos de venta.
- Agregar seeders demo (rubros/productos típicos).
- Revisar reportes/dashboard (ventas del día, pedidos pendientes).
