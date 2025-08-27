<?php
namespace App\Policies;
use App\Models\Admin;
class PermissionPolicy
{
    public function view(Admin $admin)
    {
        $entities = ['user','host', 'role', 'permission', 'setting', 'banner','faqs','gallery','review','page','category','amenities','listing','booking'];
        foreach ($entities as $entity) {
            if ($this->canViewEntity($admin, $entity)) {
                return true;
            }
        }
        return false;
    }

    private function canViewEntity(Admin $admin, $entity)
    {
        return $admin->can("read-{$entity}");
    }
}