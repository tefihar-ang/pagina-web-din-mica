-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-07-2026 a las 09:04:18
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `recetas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `color` varchar(20) DEFAULT '#f8c1cc',
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `color`, `imagen`) VALUES
(1, 'Entradas y Ensaladas', 'Entradas ligeras y ensaladas frescas', '#f8c1cc', 'entradas-y-ensaladas.jpg'),
(2, 'Platos Principales', 'Platos principales sustanciosos', '#f8c1cc', 'platos-principales.jpg'),
(3, 'Postres y Dulces', 'Deliciosos postres y dulces', '#f8c1cc', 'postres-y-dulces.jpg'),
(4, 'Bebidas', 'Refrescantes bebidas y aguas frescas', '#f8c1cc', 'bebidas.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas`
--

CREATE TABLE `recetas` (
  `id` int(11) NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `ingredientes` text NOT NULL,
  `preparacion` text NOT NULL,
  `tiempo_preparacion` int(11) DEFAULT 30,
  `porciones` int(11) DEFAULT 4,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `es_propia` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recetas`
--

INSERT INTO `recetas` (`id`, `categoria_id`, `titulo`, `imagen`, `ingredientes`, `preparacion`, `tiempo_preparacion`, `porciones`, `fecha_creacion`, `es_propia`) VALUES
(1, 1, 'Ensalada César', 'ensalada-cesar.jpg', '1 lechuga romana\n100g queso parmesano rallado\n1 taza pan tostado en cubos\nAderezo: ½ taza mayonesa, 1 diente ajo, jugo ½ limón, 1 cda mostaza, sal y pimienta', '1. Lavar y secar la lechuga, cortar en trozos.\n2. Mezclar todos los ingredientes del aderezo hasta integrar.\n3. Colocar la lechuga en plato, agregar pan, queso y bañar con aderezo.', 20, 4, '2026-07-23 04:25:09', 0),
(2, 1, 'Guacamole', 'guacamole.jpg', '3 aguacates maduros\n1 tomate picado\n½ cebolla picada\n1 chile jalapeño sin semillas picado\nJugo de 1 limón, sal y cilantro al gusto', '1. Machacar los aguacates en tazón.\n2. Agregar tomate, cebolla, chile y mezclar.\n3. Incorporar limón, sal y cilantro; servir con totopos.', 10, 6, '2026-07-23 04:25:09', 0),
(3, 1, 'Quesadillas de flor de calabaza', 'quesadillas-de-flor-de-calabaza.jpg', '8 tortillas de maíz\n200g queso Oaxaca\n1 taza flor de calabaza limpia\nMantequilla y sal', '1. Sofreír la flor con un poco de sal 2 min.\n2. Calentar tortilla, poner queso y flor, doblar.\n3. Dorar en sartén con mantequilla hasta derretir queso.', 15, 4, '2026-07-23 04:25:09', 0),
(4, 1, 'Ensalada de nopales', 'ensalada-de-nopales.jpg', '5 nopales cocidos y picados\n1 tomate picado\n½ cebolla picada\nQueso fresco desmoronado\nJugo de limón, sal y aceite', '1. Mezclar nopales con tomate y cebolla.\n2. Agregar queso, limón, sal y un chorrito de aceite.\n3. Dejar reposar 10 min antes de servir.', 15, 4, '2026-07-23 04:25:09', 0),
(5, 1, 'Crema de elote', 'crema-de-elote.jpg', '4 elotes desgranados\n1 cebolla troceada\n2 tazas caldo de pollo\n1 taza crema\nMantequilla, sal y pimienta', '1. Sofreír cebolla y elote en mantequilla 5 min.\n2. Agregar caldo, cocinar 10 min; licuar y colar.\n3. Regresar a fuego, agregar crema, sazonar y servir caliente.', 25, 4, '2026-07-23 04:25:09', 0),
(6, 1, 'Tostadas de ceviche de pescado', 'tostadas-de-ceviche-de-pescado.jpg', '300g pescado blanco en cubos\nJugo de 4 limones\n½ cebolla morada en rodajas\n1 tomate picado, cilantro y chile\n6 tostadas de maíz', '1. Cubrir pescado con limón y dejar cocinar 15 min.\n2. Escurrir exceso, mezclar con vegetales y sazonar.\n3. Servir sobre las tostadas.', 20, 6, '2026-07-23 04:25:09', 0),
(7, 1, 'Ensalada de frutas con crema', 'ensalada-de-frutas-con-crema.jpg', '1 taza melón, 1 taza piña, 1 plátano\n½ taza crema ácida\n2 cdas azúcar\nGranola y nueces picadas', '1. Cortar frutas en trozos.\n2. Mezclar crema con azúcar.\n3. Servir frutas bañadas con crema y decorar con granola.', 10, 4, '2026-07-23 04:25:09', 0),
(8, 2, 'Mole poblano con pollo', 'mole-poblano-con-pollo.jpg', '8 piezas de pollo cocido\n2 chiles anchos, 2 chiles mulatos, 1 chile pasilla\n1 jitomate, ½ cebolla, 2 dientes ajo\n1 tortilla frita, 1 cda ajonjolí, canela, clavo y chocolate amargo', '1. Hidratar chiles, licuar con vegetales, especias y tortilla.\n2. Freír la salsa, agregar caldo de cocción y chocolate derretido.\n3. Cocinar 15 min más, agregar pollo y servir con arroz.', 60, 6, '2026-07-23 04:25:09', 0),
(9, 2, 'Tacos al pastor', 'tacos-al-pastor.jpg', '500g pierna de cerdo en tiras\nAdobo: 3 chiles guajillo, vinagre, achiote, ajo, cebolla y piña\n10 tortillas, piña en rodajas y cilantro', '1. Licuar todos los ingredientes del adobo, marinar carne 2 h.\n2. Cocinar carne en sartén o comal hasta dorar.\n3. Servir en tortillas con piña, cilantro y cebolla.', 45, 5, '2026-07-23 04:25:09', 0),
(10, 2, 'Arroz a la mexicana', 'arroz-a-la-mexicana.jpg', '2 tazas arroz blanco\n3 tomates maduros\n½ cebolla, 2 dientes ajo\n4 tazas caldo de pollo\nAceite y sal', '1. Lavar y freír arroz hasta dorar.\n2. Licuar tomate, cebolla y ajo; agregar al arroz.\n3. Verter caldo, sazonar y cocinar a fuego bajo 20 min.', 30, 6, '2026-07-23 04:25:09', 0),
(11, 2, 'Chiles rellenos de queso', 'chiles-rellenos-de-queso.jpg', '6 chiles poblanos asados y pelados\n200g queso panela\n3 claras y 2 yemas de huevo\nHarina, aceite y salsa de tomate', '1. Rellenar chiles con queso y cerrar con palillos.\n2. Pasar por harina y luego por huevo batido a punto de nieve.\n3. Freír hasta dorar, servir con salsa caliente.', 40, 6, '2026-07-23 04:25:09', 0),
(12, 2, 'Bistec con papas a la mexicana', 'bistec-con-papas-a-la-mexicana.jpg', '500g bistec de res en trozos\n4 papas peladas y cortadas\n1 tomate, ½ cebolla, 1 chile serrano\nAceite, sal y pimienta', '1. Freír papas hasta dorar y reservar.\n2. En la misma sartén cocinar carne con sal y pimienta.\n3. Agregar vegetales picados y papas, cocinar 5 min más.', 35, 4, '2026-07-23 04:25:09', 0),
(13, 2, 'Pescado a la veracruzana', 'pescado-a-la-veracruzana.jpg', '4 filetes de pescado\n4 tomates picados\n½ cebolla, 2 dientes ajo, aceitunas y alcaparras\nOrégano, sal y aceite', '1. Sofreír cebolla, ajo y tomate con orégano.\n2. Agregar aceitunas, alcaparras y colocar filetes encima.\n3. Tapar y cocinar a fuego bajo 12 min.', 25, 4, '2026-07-23 04:25:09', 0),
(14, 2, 'Lasaña de carne', 'lasana-de-carne.jpg', '12 láminas de pasta para lasaña\n500g carne molida\nSalsa de tomate y salsa bechamel\nQueso mozzarella y parmesano', '1. Cocinar pasta y carne con salsa de tomate.\n2. En molde alternar capas de pasta, carne, bechamel y queso.\n3. Terminar con queso, hornear a 180°C por 25 min.', 50, 8, '2026-07-23 04:25:09', 0),
(15, 3, 'Pastel de tres leches', 'pastel-de-tres-leches.jpg', '4 huevos, 1 taza azúcar, 1 taza harina\n1 lata leche condensada, 1 lata evaporada, 1 taza leche entera\nCrema batida y fruta para decorar', '1. Batir huevos con azúcar, agregar harina y hornear 25 min a 180°C.\n2. Mezclar las tres leches y bañar el pastel caliente.\n3. Dejar enfriar, decorar con crema y servir.', 45, 10, '2026-07-23 04:25:09', 0),
(16, 3, 'Flan de vainilla', 'flan-de-vainilla.jpg', '1 lata leche condensada\n1 lata leche evaporada\n4 huevos\n1 cda esencia de vainilla\nAzúcar para el caramelo', '1. Derretir azúcar en molde hasta obtener caramelo.\n2. Licuar leches con huevos y vainilla.\n3. Verter sobre caramelo, cocinar a baño María 40 min y enfriar.', 50, 8, '2026-07-23 04:25:09', 0),
(17, 3, 'Churros con chocolate', 'churros-con-chocolate.jpg', '1 taza agua, 1 cda azúcar, 1 pizca sal\n1 taza harina, aceite para freír\nAzúcar con canela y chocolate derretido', '1. Hervir agua con azúcar y sal, agregar harina de golpe y mezclar.\n2. Colocar en manga pastelera, formar tiras y freír.\n3. Rebozar en azúcar-canela y acompañar con chocolate.', 25, 6, '2026-07-23 04:25:09', 0),
(18, 3, 'Arroz con leche', 'arroz-con-leche.jpg', '1 taza arroz\n4 tazas leche\n1 raja de canela\n½ taza azúcar\nPasas y canela en polvo', '1. Cocinar arroz con canela y poca agua hasta absorber.\n2. Agregar leche poco a poco moviendo constantemente.\n3. Añadir azúcar y pasas, cocinar hasta espesar.', 40, 6, '2026-07-23 04:25:09', 0),
(19, 3, 'Gelatina de mosaico', 'gelatina-de-mosaico.jpg', 'Gelatinas de sabores distintos preparadas y cortadas\n1 lata leche condensada\n2 tazas agua caliente\n2 sobres gelatina sin sabor', '1. Disolver gelatina sin sabor en agua caliente, mezclar con leche condensada.\n2. Colocar trozos de gelatinas de colores en molde.\n3. Verter la mezcla de leche y refrigerar hasta cuajar.', 30, 8, '2026-07-23 04:25:09', 0),
(20, 3, 'Buñuelos con miel', 'bunuelos-con-miel.jpg', '2 tazas harina, 1 huevo, 1 cda azúcar\n1 cda mantequilla, leche necesaria\nMiel de piloncillo con canela', '1. Amasar todo hasta obtener masa suave, reposar 30 min.\n2. Estirar discos finos y freír hasta dorar.\n3. Servir bañados con miel caliente.', 45, 8, '2026-07-23 04:25:09', 0),
(21, 3, 'Fresas con crema', 'fresas-con-crema.jpg', '500g fresas limpias y cortadas\n2 tazas crema ácida\n½ taza azúcar\n1 cda esencia de vainilla', '1. Mezclar crema con azúcar y vainilla.\n2. Colocar fresas en copas y verter la crema.\n3. Refrigerar 30 min antes de servir.', 10, 4, '2026-07-23 04:25:09', 0),
(22, 4, 'Agua de horchata', 'agua-de-horchata.jpg', '1 taza arroz remojado 4 h\n1 raja de canela\n1 taza azúcar\n2 litros agua y hielo', '1. Licuar arroz con canela y poca agua.\n2. Colar, agregar resto del agua, azúcar y mezclar.\n3. Servir muy fría.', 15, 8, '2026-07-23 04:25:09', 0),
(23, 4, 'Café de olla', 'cafe-de-olla.jpg', '1 litro agua\n4 cdas café molido\n1 raja de canela\nPiloncillo al gusto', '1. Hervir agua con canela y piloncillo hasta disolver.\n2. Agregar café, apagar fuego y tapar 5 min.\n3. Colar y servir caliente.', 10, 4, '2026-07-23 04:25:09', 0),
(24, 4, 'Agua de jamaica', 'agua-de-jamaica.jpg', '1 taza flor de jamaica\n2 litros agua\nAzúcar al gusto y hielo', '1. Hervir flor en 1 litro de agua 5 min, apagar y reposar.\n2. Colar, agregar el resto del agua y azúcar.\n3. Servir con mucho hielo.', 10, 8, '2026-07-23 04:25:09', 0),
(25, 4, 'Champurrado', 'champurrado.jpg', '1 litro agua\n1 raja canela\n3 cdas masa de maíz disuelta\nChocolate de mesa y azúcar', '1. Hervir agua con canela, agregar masa y chocolate.\n2. Mover constantemente hasta espesar y disolver.\n3. Endulzar y servir caliente.', 15, 4, '2026-07-23 04:25:09', 0),
(26, 4, 'Jugo verde', 'jugo-verde.jpg', '2 pepinos pelados\n3 limones\n1 taza piña\n1 taza espinacas\nAgua y hielo', '1. Licuar todos los ingredientes con poca agua.\n2. Colar si se desea y agregar más agua.\n3. Servir frío.', 8, 2, '2026-07-23 04:25:09', 0),
(27, 4, 'Atole de vainilla', 'atole-de-vainilla.jpg', '1 litro leche\n3 cdas fécula de maíz disuelta\nAzúcar y esencia de vainilla', '1. Calentar leche con azúcar y vainilla.\n2. Agregar fécula disuelta moviendo sin parar.\n3. Cocinar hasta espesar y servir caliente.', 12, 4, '2026-07-23 04:25:09', 0),
(28, 4, 'Limonada con hierbabuena', 'limonada-con-hierbabuena.jpg', '6 limones\n1 litro agua\nAzúcar al gusto\nUn manojo de hierbabuena', '1. Exprimir limones, mezclar con agua y azúcar.\n2. Agregar hojas de hierbabuena y hielo.\n3. Servir fría.', 10, 6, '2026-07-23 04:25:09', 0);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `recetas_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
