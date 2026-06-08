<?php
$pageTitle = 'Modifier la Recette - Marrakech Food Lovers';

require_once __DIR__ . '/../layout/header.php';
?>

<div class="page-header">
    <h2>Modifier la Recette</h2>
    <a href="<?= BASE_URL ?>/recettes" class="btn btn-secondary">← Retour</a>
</div>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-<?php echo htmlspecialchars($_SESSION['flash']['type']); ?>">
        <?php echo htmlspecialchars($_SESSION['flash']['message']); ?>
    </div>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<?php if (!isset($recipe) || $recipe === null): ?>
    <div class="alert alert-danger">Recette non trouvée.</div>
    <a href="<?= BASE_URL ?>/recettes" class="btn btn-secondary">Retour à la liste</a>
<?php else: ?>

<form method="POST" action="<?= BASE_URL ?>/recettes/update/<?php echo $recipe->getId(); ?>" class="recipe-form">
    <div class="form-group">
        <label for="title">Titre de la recette *</label>
        <input type="text" id="title" name="title" required class="form-control" 
               value="<?php echo htmlspecialchars($recipe->getTitle()); ?>">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="prep_time">Temps de préparation (min)</label>
            <input type="number" id="prep_time" name="prep_time" class="form-control" min="0"
                   value="<?php echo htmlspecialchars($recipe->getPrepTime() ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="cook_time">Temps de cuisson (min)</label>
            <input type="number" id="cook_time" name="cook_time" class="form-control" min="0"
                   value="<?php echo htmlspecialchars($recipe->getCookTime() ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="portions">Portions</label>
            <input type="number" id="portions" name="portions" class="form-control" min="1"
                   value="<?php echo htmlspecialchars($recipe->getPortions() ?? ''); ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="category_id">Catégorie</label>
        <select id="category_id" name="category_id" class="form-control">
            <option value="">-- Sélectionner une catégorie --</option>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category->getId(); ?>"
                        <?php echo ($recipe->getCategoryId() == $category->getId()) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category->getName()); ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="ingredients">Ingrédients *</label>
        <textarea id="ingredients" name="ingredients" required class="form-control" rows="6"
                  placeholder="Liste des ingrédients (un par ligne)"><?php echo htmlspecialchars($recipe->getIngredients()); ?></textarea>
    </div>

    <div class="form-group">
        <label for="instructions">Instructions *</label>
        <textarea id="instructions" name="instructions" required class="form-control" rows="10"
                  placeholder="Étapes de préparation"><?php echo htmlspecialchars($recipe->getInstructions()); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="<?= BASE_URL ?>/recettes" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<?php endif; ?>

<?php
require_once __DIR__ . '/../layout/footer.php';
