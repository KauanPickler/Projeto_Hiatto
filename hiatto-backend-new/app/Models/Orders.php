<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Orders extends Model
{
    protected $table = 'orders'; 

    use HasApiTokens, HasFactory, HasRoles;

    protected $fillable = [
        'code',
        'order_date',
        'client_name',
        'client_cpf',
        'situation',
        'total_value',
        'discount',
        'total_sale',
        'freight',
        'other_expenses',
        'sale_date',
        'delivery_forecast',
        'shipping_date',
        'derivacoes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'order_date' => 'date',
        'sale_date' => 'date',
        'delivery_forecast' => 'date',
        'shipping_date' => 'date',
        'total_value' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_sale' => 'decimal:2',
        'freight' => 'decimal:2',
        'other_expenses' => 'decimal:2',
        'derivacoes' => 'array', // Cast para array automaticamente
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        // Adicione campos que devem ser ocultos na serialização, se necessário
    ];

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'code'; // Usar 'code' como chave de rota em vez de 'id'
    }

    /**
     * Scope para filtrar por situação
     */
    public function scopeBySituation($query, $situation)
    {
        return $query->where('situation', $situation);
    }

    /**
     * Scope para filtrar por cliente
     */
    public function scopeByClient($query, $clientName)
    {
        return $query->where('client_name', 'like', '%' . $clientName . '%');
    }

    /**
     * Scope para filtrar por período
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('order_date', [$startDate, $endDate]);
    }

    /**
     * Accessor para formatar o valor total
     */
    public function getFormattedTotalValueAttribute()
    {
        return 'R$ ' . number_format($this->total_value, 2, ',', '.');
    }

    /**
     * Accessor para formatar o CPF
     */
    public function getFormattedCpfAttribute()
    {
        $cpf = preg_replace('/\D/', '', $this->client_cpf);
        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $cpf);
    }

    /**
     * Mutator para garantir que o CPF seja salvo apenas com números
     */
    public function setClientCpfAttribute($value)
    {
        $this->attributes['client_cpf'] = preg_replace('/\D/', '', $value);
    }
}