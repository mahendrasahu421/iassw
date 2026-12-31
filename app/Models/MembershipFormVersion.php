<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipFormVersion extends Model
{
    use HasFactory;

    protected $fillable = [
        'membership_form_id',
        'version_number',
        'status',
        'schema_json',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'version_number' => 'integer',
        'schema_json'    => 'array',
        'published_at'   => 'datetime',
    ];

    public function form(): BelongsTo
    {
        return $this->belongsTo(MembershipForm::class, 'membership_form_id');
    }

    public function membershipForm(): BelongsTo
    {
        return $this->form();
    }

    public function fields(): HasMany
    {
        return $this->hasMany(MembershipFormField::class, 'form_version_id')->orderBy('sort_order', 'asc');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(MembershipFormSubmission::class, 'form_version_id');
    }

    /**
     * Compile current relational fields into schema_json snapshot.
     */
    public function compileSchema(): array
    {
        $fields = $this->fields()->with('options')->get();
        $schema = [];

        foreach ($fields as $field) {
            $schema[] = [
                'id'                   => $field->id,
                'field_key'            => $field->field_key,
                'label'                => $field->label,
                'field_type'           => $field->field_type,
                'placeholder'          => $field->placeholder,
                'help_text'            => $field->help_text,
                'default_value'        => $field->default_value,
                'is_required'          => (bool) $field->is_required,
                'min_length'           => $field->min_length,
                'max_length'           => $field->max_length,
                'min_value'            => $field->min_value,
                'max_value'            => $field->max_value,
                'validation_rules'     => $field->validation_rules,
                'field_width'          => $field->field_width,
                'sort_order'           => $field->sort_order,
                'css_class'            => $field->css_class,
                'custom_error_message' => $field->custom_error_message,
                'conditional_rules'    => $field->conditional_rules,
                'options'              => $field->options->map(fn($o) => [
                    'label'      => $o->option_label,
                    'value'      => $o->option_value,
                    'is_default' => (bool) $o->is_default,
                    'sort_order' => $o->sort_order,
                ])->values()->all(),
            ];
        }

        $this->schema_json = $schema;
        $this->save();

        return $schema;
    }
}
