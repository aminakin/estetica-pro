<?php

/**
 * Синглтон для сбора и вывода микроразметки в формате json-ld
 */
class SchemaOrg
{
    protected static ?SchemaOrg $instance = null;

    private $data = [

    ];

    private function __construct()
    {
    }

    private function __clone()
    {
    }

    public static function getInstance(): self
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function addData(array $data): self
    {
        $this->data = $data;

        return $this;
    }

    public function getData(): array
    {
        return $this->data;
    }
}