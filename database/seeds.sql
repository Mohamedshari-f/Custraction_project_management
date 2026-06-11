-- ============================================================
-- Construction ERP - Seed Data
-- Default password for all demo users: Admin@123
-- Hash: password_hash('Admin@123', PASSWORD_BCRYPT)
-- ============================================================

USE construction_erp;

-- Roles
INSERT INTO roles (name, slug, description) VALUES
('Super Admin', 'super-admin', 'Full system access'),
('Project Manager', 'project-manager', 'Manages projects, budgets, and approvals'),
('Site Engineer', 'site-engineer', 'Site operations, reports, and material requests'),
('Store Manager', 'store-manager', 'Inventory and material issuance'),
('Accountant', 'accountant', 'Financial records, expenses, and payroll');

-- Permissions
INSERT INTO permissions (name, slug, module) VALUES
('View Dashboard', 'dashboard.view', 'dashboard'),
('Manage Users', 'users.manage', 'users'),
('Manage Roles', 'roles.manage', 'roles'),
('View Activity Logs', 'audit.view', 'audit'),
('Manage Projects', 'projects.manage', 'projects'),
('View Projects', 'projects.view', 'projects'),
('Manage Budgets', 'budgets.manage', 'budgets'),
('View Budgets', 'budgets.view', 'budgets'),
('Manage Inventory', 'inventory.manage', 'inventory'),
('View Inventory', 'inventory.view', 'inventory'),
('Create Material Requests', 'material-requests.create', 'material-requests'),
('Approve Material Requests', 'material-requests.approve', 'material-requests'),
('Issue Materials', 'material-requests.issue', 'material-requests'),
('Manage Workers', 'workers.manage', 'workers'),
('View Workers', 'workers.view', 'workers'),
('Manage Attendance', 'attendance.manage', 'attendance'),
('View Attendance', 'attendance.view', 'attendance'),
('Manage Payroll', 'payroll.manage', 'payroll'),
('View Payroll', 'payroll.view', 'payroll'),
('Manage Expenses', 'expenses.manage', 'expenses'),
('View Expenses', 'expenses.view', 'expenses'),
('Manage Contractors', 'contractors.manage', 'contractors'),
('View Contractors', 'contractors.view', 'contractors'),
('Manage Daily Reports', 'daily-reports.manage', 'daily-reports'),
('View Daily Reports', 'daily-reports.view', 'daily-reports'),
('Manage Progress', 'progress.manage', 'progress'),
('View Progress', 'progress.view', 'progress'),
('Manage Documents', 'documents.manage', 'documents'),
('View Documents', 'documents.view', 'documents'),
('View Reports', 'reports.view', 'reports'),
('Export Reports', 'reports.export', 'reports'),
('Use AI Features', 'ai.use', 'ai'),
('Manage Notifications', 'notifications.manage', 'notifications');

-- Super Admin gets all permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Project Manager permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug IN (
    'dashboard.view','projects.manage','projects.view','budgets.manage','budgets.view',
    'material-requests.approve','workers.view','attendance.view','expenses.view',
    'contractors.manage','contractors.view','daily-reports.view','progress.manage',
    'progress.view','documents.view','reports.view','reports.export','ai.use',
    'notifications.manage'
);

-- Site Engineer permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE slug IN (
    'dashboard.view','projects.view','material-requests.create','workers.view',
    'attendance.manage','attendance.view','daily-reports.manage','daily-reports.view',
    'progress.view','documents.view','ai.use','notifications.manage'
);

-- Store Manager permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 4, id FROM permissions WHERE slug IN (
    'dashboard.view','inventory.manage','inventory.view','material-requests.issue',
    'reports.view','notifications.manage'
);

-- Accountant permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 5, id FROM permissions WHERE slug IN (
    'dashboard.view','budgets.view','expenses.manage','expenses.view',
    'payroll.manage','payroll.view','contractors.view','reports.view',
    'reports.export','ai.use','notifications.manage'
);

-- Default Users (password: Admin@123)
INSERT INTO users (role_id, name, email, password, phone) VALUES
(1, 'System Administrator', 'admin@construction.com', '$2y$10$CgALxqz470msVbIHaN4Pb.n4LSLMGSBf.eX1q6tUhOX7khhKeJ9OO', '+1234567890'),
(2, 'John Manager', 'manager@construction.com', '$2y$10$CgALxqz470msVbIHaN4Pb.n4LSLMGSBf.eX1q6tUhOX7khhKeJ9OO', '+1234567891'),
(3, 'Mike Engineer', 'engineer@construction.com', '$2y$10$CgALxqz470msVbIHaN4Pb.n4LSLMGSBf.eX1q6tUhOX7khhKeJ9OO', '+1234567892'),
(4, 'Sarah Store', 'store@construction.com', '$2y$10$CgALxqz470msVbIHaN4Pb.n4LSLMGSBf.eX1q6tUhOX7khhKeJ9OO', '+1234567893'),
(5, 'Lisa Accountant', 'accountant@construction.com', '$2y$10$CgALxqz470msVbIHaN4Pb.n4LSLMGSBf.eX1q6tUhOX7khhKeJ9OO', '+1234567894');

-- Sample Projects
INSERT INTO projects (project_name, project_code, client_name, location, description, budget, start_date, end_date, status, progress_percentage, created_by) VALUES
('Skyline Tower', 'PRJ-001', 'Metro Developers', 'Downtown District', 'High-rise commercial building construction', 2500000.00, '2025-01-15', '2026-12-31', 'active', 45.00, 1),
('Green Valley Residences', 'PRJ-002', 'Valley Homes Inc', 'Suburban Area', 'Residential complex with 50 units', 1800000.00, '2025-03-01', '2026-06-30', 'active', 30.00, 1),
('Industrial Warehouse', 'PRJ-003', 'LogiCorp Ltd', 'Industrial Zone', 'Large scale warehouse facility', 950000.00, '2024-06-01', '2025-05-31', 'completed', 100.00, 1),
('Bridge Rehabilitation', 'PRJ-004', 'City Council', 'River Crossing', 'Bridge structural rehabilitation', 750000.00, '2025-02-01', '2025-08-31', 'on_hold', 20.00, 1);

-- Budgets for Project 1
INSERT INTO budgets (project_id, category, allocated_amount, spent_amount) VALUES
(1, 'materials', 1000000.00, 420000.00),
(1, 'labor', 800000.00, 350000.00),
(1, 'equipment', 400000.00, 180000.00),
(1, 'miscellaneous', 300000.00, 95000.00);

-- Materials
INSERT INTO materials (material_name, category, unit, reorder_level, unit_cost, supplier, barcode) VALUES
('Portland Cement', 'Cement', 'bag', 50, 8.50, 'BuildMart Supplies', 'MAT-CEM-001'),
('Steel Rebar 12mm', 'Steel', 'ton', 5, 650.00, 'SteelCorp', 'MAT-STL-012'),
('Concrete Blocks', 'Masonry', 'piece', 500, 1.25, 'BlockMasters', 'MAT-BLK-001'),
('Sand (Fine)', 'Aggregates', 'cubic meter', 20, 35.00, 'QuarryCo', 'MAT-SND-001'),
('Gravel', 'Aggregates', 'cubic meter', 15, 40.00, 'QuarryCo', 'MAT-GRV-001'),
('Electrical Cable 2.5mm', 'Electrical', 'meter', 200, 2.50, 'ElectroSupply', 'MAT-ELC-025'),
('PVC Pipe 4 inch', 'Plumbing', 'meter', 100, 5.75, 'PipeWorks', 'MAT-PVC-004'),
('Paint (Exterior)', 'Finishing', 'gallon', 30, 45.00, 'ColorPro', 'MAT-PNT-EXT');

-- Inventory
INSERT INTO inventory (material_id, quantity, stock_status) VALUES
(1, 120, 'available'),
(2, 8, 'available'),
(3, 2500, 'available'),
(4, 45, 'available'),
(5, 12, 'low_stock'),
(6, 800, 'available'),
(7, 350, 'available'),
(8, 25, 'low_stock');

-- Workers
INSERT INTO workers (employee_id, full_name, phone, email, address, position, department, salary, hire_date, project_id) VALUES
('EMP-001', 'Ahmed Hassan', '+1111111111', 'ahmed@worker.com', '123 Worker St', 'engineer', 'Engineering', 5500.00, '2024-01-15', 1),
('EMP-002', 'Carlos Mendez', '+1111111112', 'carlos@worker.com', '456 Builder Ave', 'mason', 'Construction', 3200.00, '2024-03-01', 1),
('EMP-003', 'James Wilson', '+1111111113', 'james@worker.com', '789 Trade Rd', 'carpenter', 'Construction', 3400.00, '2024-02-15', 1),
('EMP-004', 'David Chen', '+1111111114', 'david@worker.com', '321 Electric Ln', 'electrician', 'Electrical', 3800.00, '2024-04-01', 2),
('EMP-005', 'Robert Smith', '+1111111115', 'robert@worker.com', '654 Pipe St', 'plumber', 'Plumbing', 3600.00, '2024-05-01', 2);

-- Progress Tracking
INSERT INTO progress_tracking (project_id, phase, planned_progress, actual_progress, start_date, end_date, updated_by) VALUES
(1, 'foundation', 100, 100, '2025-01-15', '2025-04-30', 1),
(1, 'structure', 80, 65, '2025-03-01', '2025-10-31', 1),
(1, 'roofing', 40, 20, '2025-08-01', '2026-01-31', 1),
(1, 'electrical', 20, 10, '2025-09-01', '2026-04-30', 1),
(1, 'plumbing', 20, 15, '2025-09-01', '2026-04-30', 1),
(1, 'finishing', 0, 0, '2026-01-01', '2026-12-31', 1);

-- Milestones
INSERT INTO project_milestones (project_id, title, description, due_date, status) VALUES
(1, 'Foundation Complete', 'Complete foundation work', '2025-04-30', 'completed'),
(1, 'Structure Level 5', 'Complete structure up to level 5', '2025-08-31', 'in_progress'),
(1, 'Roofing Complete', 'Complete roofing installation', '2026-01-31', 'pending');

-- Contractors
INSERT INTO contractors (contractor_name, contact_person, phone, email, project_id, contract_type, contract_amount, paid_amount, start_date, end_date, progress) VALUES
('PowerTech Electrical', 'Tom Richards', '+2222222221', 'tom@powertech.com', 1, 'electrical', 150000.00, 45000.00, '2025-06-01', '2026-04-30', 30.00),
('FlowMaster Plumbing', 'Anna Lee', '+2222222222', 'anna@flowmaster.com', 1, 'plumbing', 120000.00, 36000.00, '2025-06-01', '2026-04-30', 30.00),
('ColorCraft Painters', 'Mark Johnson', '+2222222223', 'mark@colorcraft.com', 2, 'painting', 85000.00, 0, '2025-09-01', '2026-05-31', 0);

-- Sample Expenses
INSERT INTO expenses (project_id, expense_title, category, amount, expense_date, recorded_by) VALUES
(1, 'Cement Purchase - Batch 1', 'material_purchase', 8500.00, '2025-02-15', 5),
(1, 'Equipment Rental - Crane', 'equipment_rental', 12000.00, '2025-03-01', 5),
(1, 'Fuel for Site Vehicles', 'fuel', 2500.00, '2025-03-15', 5),
(1, 'Worker Transportation', 'transportation', 1800.00, '2025-04-01', 5),
(2, 'Steel Rebar Delivery', 'material_purchase', 15000.00, '2025-04-10', 5);

-- Sample Notifications
INSERT INTO notifications (user_id, type, title, message, link) VALUES
(1, 'low_stock', 'Low Stock Alert', 'Gravel stock is below reorder level (12 cubic meters remaining).', '/inventory'),
(1, 'budget_warning', 'Budget Warning', 'Skyline Tower materials budget is 85% utilized.', '/budgets?project_id=1'),
(2, 'project_delay', 'Project Delay Alert', 'Bridge Rehabilitation is behind schedule.', '/projects/4');
