<?php

interface DataTransferObjectInterface 
{
	public function toArray(): array;
}

interface NullObjectDto
{
	public static function defaultObject(): self;
}


final class SongDto implements DataTransferObjectInterface, NullObjectDto
{
	public function __construct(
		public readonly string $id,
		public readonly string $name,
		public readonly string $author,
		public readonly string|null $coAuthor = null,
	){}
	
	public function withId(string $id)
	{
		return new self($id, $this->name, $this->author, $this->coAuthor);
	}
	
	public function withName(string $name)
	{
		return new self($this->id, $name, $this->author, $this->coAuthor);
	}
	
	public function toArray(): array
	{
		return [
			'id'=> $this->id,
			'name' => $this->name,
			'author' => $this->author,
			'co_author' => $this->coAuthor,
		];
	}
	
	public static function defaultObject(): self
	{
		return new self('Unknown id', 'Unknown name', 'Unknown author', null);
	}
}

$songData = new SongDto('some_uuid', 'Never Gonna Give You Up', 'Rick Astly');
$songData2 = $songData->withId('new_uuid');
$songData3 = SongDto::defaultObject();

var_dump($songData);
var_dump($songData2->toArray());
var_dump($songData3->toArray());

