<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeDocument extends Model
{
    protected $table = 'employee_documents';

    protected $fillable = [
        'employee_id',
        'document_category_id',
        'sub_document_category_id',
        'sub_sub_document_category_id',
        'document_name',
        'file_path',
        'file_type',
        'file_size',
        'remarks',
        'uploaded_by',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    /**
     * Get the document category
     */
    public function documentCategory(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'document_category_id');
    }

    /**
     * Get the sub document category
     */
    public function subDocumentCategory(): BelongsTo
    {
        return $this->belongsTo(SubDocumentCategory::class, 'sub_document_category_id');
    }

    /**
     * Get the sub-sub document category
     */
    public function subSubDocumentCategory(): BelongsTo
    {
        return $this->belongsTo(SubSubDocumentCategory::class, 'sub_sub_document_category_id');
    }

    /**
     * Get the employee who owns this document
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Get the user who uploaded this document
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Check if file is an image
     */
    public function isImage(): bool
    {
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        return in_array(strtolower($this->file_type), $imageExtensions);
    }

    /**
     * Check if file is a PDF
     */
    public function isPdf(): bool
    {
        return strtolower($this->file_type) === 'pdf';
    }

    /**
     * Check if file is a Word document
     */
    public function isWord(): bool
    {
        $wordExtensions = ['doc', 'docx'];
        return in_array(strtolower($this->file_type), $wordExtensions);
    }

    /**
     * Check if file is an Excel spreadsheet
     */
    public function isExcel(): bool
    {
        $excelExtensions = ['xls', 'xlsx', 'csv'];
        return in_array(strtolower($this->file_type), $excelExtensions);
    }
}
