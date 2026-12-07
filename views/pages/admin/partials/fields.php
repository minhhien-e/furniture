<?php
foreach ($fields as $key => $value):
    $label = $labels[$key] ?? (is_int($key) ? 'Mục ' . ($key + 1) : $key);
    $fieldName = $fieldPrefix . '[' . $key . ']';
    ?>

    <?php if (is_array($value)): ?>
        <fieldset>
            <legend><?= $escape($label) ?></legend>
            <?php
            $fields = $value;
            $parentPrefix = $fieldPrefix;
            $fieldPrefix = $fieldName;
            require __DIR__ . '/fields.php';
            $fieldPrefix = $parentPrefix;
            ?>
        </fieldset>
    <?php else: ?>
        <?php
        $isLongText = in_array($key, ['description', 'intro'], true)
            || strlen((string) $value) > 150;
        ?>
        <label class="field">
            <span><?= $escape($label) ?></span>

            <?php if ($isLongText): ?>
                <textarea
                    name="<?= $escape($fieldName) ?>"
                    rows="4"
                    required
                ><?= $escape((string) $value) ?></textarea>
            <?php else: ?>
                <input
                    type="text"
                    name="<?= $escape($fieldName) ?>"
                    value="<?= $escape((string) $value) ?>"
                    required
                >
            <?php endif; ?>
        </label>
    <?php endif; ?>
<?php endforeach; ?>
