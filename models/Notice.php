<?php

class Notice {

  public int $id;
  public string $user_id;
  public string $title;
  public string $description;
  public string $filename;
  public string $created_at;

  public function __construct (int $id, string $user_id, string $title, string $description, string $filename, string $created_at) {
    $this->id = $id;
    $this->user_id = $user_id;
    $this->title = $title;
    $this->description = $description;
    $this->filename = $filename;
    $this->created_at = $created_at;
  }
}