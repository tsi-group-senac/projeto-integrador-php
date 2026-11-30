-- ==========================================================
-- Destyn Trips — DQL (consultas de exemplo)
-- Úteis para dashboard admin, catálogo e histórico do cliente
-- ==========================================================

USE projeto_integrador;

-- Pacotes ativos com destino (catálogo)
SELECT p.id, p.title, p.summary, p.duration_days, p.price, d.name AS destination
FROM packages p
INNER JOIN destinations d ON d.id = p.destination_id
WHERE p.is_active = 1 AND d.is_active = 1
ORDER BY p.title;

-- Totais administrativos
SELECT
    (SELECT COUNT(*) FROM users WHERE role = 'customer') AS total_customers,
    (SELECT COUNT(*) FROM purchases WHERE status = 'confirmed') AS total_purchases,
    (SELECT COUNT(*) FROM packages WHERE is_active = 1) AS active_packages;

-- Histórico de um cliente (exemplo: Marina Costa)
SELECT u.name, p.title, d.name AS destination, pu.status, pu.purchased_at
FROM purchases pu
INNER JOIN users u ON u.id = pu.user_id
INNER JOIN packages p ON p.id = pu.package_id
INNER JOIN destinations d ON d.id = p.destination_id
WHERE u.email = 'marina.costa@destyntrips.com'
ORDER BY pu.purchased_at DESC;

-- Pacotes mais reservados
SELECT p.title, COUNT(pu.id) AS reservations
FROM packages p
LEFT JOIN purchases pu ON pu.package_id = p.id
GROUP BY p.id, p.title
ORDER BY reservations DESC, p.title;

-- Clientes com quantidade de reservas
SELECT u.id, u.name, u.email, COUNT(pu.id) AS purchase_count
FROM users u
LEFT JOIN purchases pu ON pu.user_id = u.id
WHERE u.role = 'customer'
GROUP BY u.id, u.name, u.email
ORDER BY purchase_count DESC, u.name;

-- Destinos sem pacote ativo
SELECT d.id, d.name
FROM destinations d
LEFT JOIN packages p ON p.destination_id = d.id AND p.is_active = 1
WHERE d.is_active = 1 AND p.id IS NULL;
