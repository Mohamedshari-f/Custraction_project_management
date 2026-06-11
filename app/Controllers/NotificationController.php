<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\NotificationModel;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    private NotificationModel $notifications;

    public function __construct()
    {
        $this->notifications = new NotificationModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $userId = (int) auth_user()['id'];
        $items = NotificationService::getUnread($userId);
        $all = $this->notifications->getByUser($userId, 100);

        $this->view('notifications/index', [
            'notifications' => $all,
            'unread' => $items,
            'unreadCount' => NotificationService::getUnreadCount($userId),
        ]);
    }

    public function markRead(int $id): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $userId = (int) auth_user()['id'];
        NotificationService::markAsRead($id, $userId);

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            $this->json(['success' => true, 'unread_count' => NotificationService::getUnreadCount($userId)]);
        }

        flash('success', 'Notification marked as read.');
        $this->redirect('notifications');
    }

    public function markAllRead(): void
    {
        $this->requireAuth();
        $this->validateCsrf();

        $userId = (int) auth_user()['id'];
        NotificationService::markAllAsRead($userId);

        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            $this->json(['success' => true, 'unread_count' => 0]);
        }

        flash('success', 'All notifications marked as read.');
        $this->redirect('notifications');
    }

    public function unreadCount(): void
    {
        $this->requireAuth();

        $userId = (int) auth_user()['id'];
        $this->json([
            'count' => NotificationService::getUnreadCount($userId),
        ]);
    }

    private function requireAuth(): void
    {
        if (!Auth::check()) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                $this->json(['error' => 'Unauthorized'], 401);
            }
            $this->redirect('login');
        }
    }
}
