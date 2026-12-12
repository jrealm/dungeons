<?php //>

$bundles = [];
$relations = [];

foreach ($controller->table()->getRelations() as $relation) {
    // A column hidden by a delegated column (e.g. `cust_id.title`) still needs its options when it is used as a search filter.
    if ($relation['type'] === 'association' && (!$relation['column']->invisible() || in_array($relation['column']->name(), $filtered ?? [], true))) {
        if (empty($relation['enable'])) {
            $foreign = table($relation['foreign']);
            $target = $foreign->{$relation['target']};
        } else {
            $foreign = $relation['foreign'];
            $target = $relation['target'];
        }

        $bundle = [];

        if (!$relation['column']->lazy()) {
            $model = $foreign->model();
            $name = $target->name();

            foreach ($model->query($relation['filter']) as $data) {
                $bundle[$data[$name]] = $model->toString($data);
            }
        }

        $bundles[$relation['column']->name()] = $bundle;
        $relations[$relation['column']->name()] = $relation;
    }
}
