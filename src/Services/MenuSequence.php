<?php

namespace Techaxion\UserAccess\Services;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Techaxion\UserAccess\Models\ModuleAction;

class MenuSequence
{
    public function reorder(array $labels): void
    {
        $menu = new ModuleAction;
        $menu->getConnection()->transaction(function () use ($menu, $labels): void {
            $groups = $menu->newQuery()->orderBy('id')->lockForUpdate()->get()
                ->groupBy(fn ($row) => 'module:'.$row->module_label);
            $keys = array_map(fn ($label) => 'module:'.$label, $labels);
            // Require the complete current set. A stale page must never silently
            // drop new modules, duplicate groups, or save a partial order.
            if (count($keys) !== $groups->count()
                || count(array_unique($keys)) !== count($keys)
                || array_diff($keys, $groups->keys()->all())) {
                throw ValidationException::withMessages([
                    'module_order' => 'The module list has changed or is incomplete. Reload the page and try again.',
                ]);
            }

            foreach (array_values($keys) as $index => $key) {
                $ids = $groups->get($key)->filter(fn ($row) => (int) $row->menu_sequence !== $index + 1)->modelKeys();
                if ($ids) {
                    $menu->newQuery()->whereKey($ids)->update(['menu_sequence' => $index + 1]);
                }
            }
        });
    }

    public function save(ModuleAction $menu, array $attributes): ModuleAction
    {
        return $menu->getConnection()->transaction(function () use ($menu, $attributes): ModuleAction {
            // Lock every action, including hidden/inactive actions, so a module
            // has the same position wherever it appears in the menu tree.
            $rows = $menu->newQuery()->orderBy('id')->lockForUpdate()->get();
            if (! $menu->exists) {
                // Use the same lowest sequence that the sequence page displays for each module.
                $attributes['menu_sequence'] = $rows
                    ->whereStrict('module_label', $attributes['module_label'])
                    ->min('menu_sequence') ?? ((int) $rows->max('menu_sequence') + 1);
                $menu->fill($attributes)->save();

                return $menu;
            }

            $stored = $rows->firstWhere('id', $menu->getKey());
            if (! $stored) {
                throw (new ModelNotFoundException)->setModel(ModuleAction::class, [$menu->getKey()]);
            }
            $reorder = (int) $stored->menu_sequence !== (int) $attributes['menu_sequence']
                || $stored->module_label !== $attributes['module_label'];

            $menu->fill($attributes)->save();
            if (! $reorder) {
                return $menu;
            }

            $groups = $rows->reject(fn ($row) => $row->getKey() === $menu->getKey())
                ->push($menu)
                ->sortBy([['menu_sequence', 'asc'], ['id', 'asc']])
                ->groupBy(fn ($row) => 'module:'.$row->module_label);
            $moved = $groups->pull('module:'.$menu->module_label);
            $ordered = $groups->values()->all();
            $position = max(1, min((int) $attributes['menu_sequence'], count($ordered) + 1));
            array_splice($ordered, $position - 1, 0, [$moved]);

            foreach ($ordered as $index => $group) {
                $sequence = $index + 1;
                $ids = $group->filter(fn ($row) => (int) $row->menu_sequence !== $sequence)->modelKeys();
                if ($ids) {
                    $menu->newQuery()->whereKey($ids)->update(['menu_sequence' => $sequence]);
                }
            }
            $menu->menu_sequence = $position;
            $menu->syncOriginalAttribute('menu_sequence');

            return $menu;
        });
    }
}
