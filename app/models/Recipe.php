<?php

class Recipe
{
    private int $id;
    private int $userId;
    private ?int $categoryId;
    private string $title;
    private string $ingredients;
    private string $instructions;
    private ?int $prepTime;
    private ?int $cookTime;
    private ?int $portions;
    private string $createdAt;

    private PDO $db;

    public function __construct(PDO $database)
    {
        $this->db = $database;
    }

    // ─── Getters ────────────────────────────────────────────────

    public function getId(): int { return $this->id; }

    public function getUserId(): int { return $this->userId; }

    public function getCategoryId(): ?int { return $this->categoryId; }

    public function getTitle(): string { return $this->title; }

    public function getIngredients(): string { return $this->ingredients; }

    public function getInstructions(): string { return $this->instructions; }

    public function getPrepTime(): ?int { return $this->prepTime; }

    public function getCookTime(): ?int { return $this->cookTime; }

    public function getPortions(): ?int { return $this->portions; }

    public function getCreatedAt(): string { return $this->createdAt; }

    // ─── Setters ────────────────────────────────────────────────

    public function setPrepTime(?int $prepTime): void { $this->prepTime = $prepTime; }

    public function setPortions(?int $portions): void { $this->portions = $portions; }

    // ─── Read ───────────────────────────────────────────────────

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT r.*, u.username AS username, c.name AS category_name
                                  FROM recipes r
                                  JOIN users u ON r.user_id = u.id
                                  LEFT JOIN categories c ON r.category_id = c.id
                                  ORDER BY r.created_at DESC');
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT r.*, u.username AS username
                                    FROM recipes r
                                    JOIN users u ON r.user_id = u.id
                                    WHERE r.user_id = :userId
                                    ORDER BY r.created_at DESC');
        $stmt->execute([':userId' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_CLASS, self::class);
    }

    public function getById(int $id): Recipe|false
    {
        $stmt = $this->db->prepare('SELECT * FROM recipes WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $stmt->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $stmt->fetch();
    }

    // ─── Write ──────────────────────────────────────────────────

    public function create(
        int $userId,
        string $title,
        string $ingredients,
        string $instructions,
        ?int $prepTime = null,
        ?int $cookTime = null,
        ?int $portions = null,
        ?int $categoryId = null
    ): bool {
        $stmt = $this->db->prepare('INSERT INTO recipes (user_id, category_id, title, ingredients, instructions, prep_time, cook_time, portions)
                                    VALUES (:user_id, :category_id, :title, :ingredients, :instructions, :prep_time, :cook_time, :portions)');
        return $stmt->execute([
            ':user_id' => $userId,
            ':category_id' => $categoryId,
            ':title' => $title,
            ':ingredients' => $ingredients,
            ':instructions' => $instructions,
            ':prep_time' => $prepTime,
            ':cook_time' => $cookTime,
            ':portions' => $portions,
        ]);
    }

    public function update(
        int $id,
        int $userId,
        string $title,
        string $ingredients,
        string $instructions,
        ?int $prepTime = null,
        ?int $cookTime = null,
        ?int $portions = null,
        ?int $categoryId = null
    ): bool {
        $stmt = $this->db->prepare('UPDATE recipes
                                    SET title = :title,
                                        ingredients = :ingredients,
                                        instructions = :instructions,
                                        prep_time = :prep_time,
                                        cook_time = :cook_time,
                                        portions = :portions,
                                        category_id = :category_id
                                    WHERE id = :id AND user_id = :user_id');
        return $stmt->execute([
            ':id' => $id,
            ':user_id' => $userId,
            ':title' => $title,
            ':ingredients' => $ingredients,
            ':instructions' => $instructions,
            ':prep_time' => $prepTime,
            ':cook_time' => $cookTime,
            ':portions' => $portions,
            ':category_id' => $categoryId,
        ]);
    }

    public function delete(int $id, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM recipes WHERE id = :id AND user_id = :user_id');
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }
}
