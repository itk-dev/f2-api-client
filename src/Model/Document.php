<?php

declare(strict_types=1);

namespace ItkDev\F2ApiClient\Model;

final class Document extends AbstractF2Item
{
    public const int TITLE_MAX_LENGTH = 255;

    public string $title;
    public string $description = '';
    public string $fileType = '';
    public string $contentType = '';
    public int $size = 0;
    public ?\DateTimeImmutable $createdDate = null;
    public ?\DateTimeImmutable $modifiedDate = null;

    // @mago-ignore analysis:non-documented-property
    #[\Override]
    public function setFromSimpleXMLElement(\SimpleXMLElement $sxe): static
    {
        parent::setFromSimpleXMLElement($sxe);

        $this->id = (int) $sxe->Id;
        $this->title = (string) $sxe->Title;
        $this->description = (string) $sxe->Description;
        $this->fileType = (string) $sxe->FileType;
        $this->contentType = (string) $sxe->ContentType;
        $this->size = (int) $sxe->Size;
        $this->createdDate = $this->createDateTime($sxe->CreatedDate);
        $this->modifiedDate = $this->createDateTime($sxe->ModifiedDate);

        return $this;
    }

    #[\Override]
    public function __toString(): string
    {
        return sprintf('Document %s (#%d)', $this->title, $this->id);
    }

    #[\Override]
    public function apiSerialize(): array
    {
        return [
            'Title' => $this->title,
            'Description' => $this->description,
        ];
    }
}
