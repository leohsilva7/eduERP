<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductCategory: string
{
    case FOOD = 'food'; // Alimentos
    case BEVERAGE = 'beverage'; // Bebidas
    case CLEANING = 'cleaning'; // Limpeza
    case PERSONAL_CARE = 'personal_care'; // Higiene pessoal
    case HEALTH = 'health'; // Saúde / Farmácia
    case ELECTRONICS = 'electronics'; // Eletrônicos
    case HOME_APPLIANCES = 'home_appliances'; // Eletrodomésticos
    case FURNITURE = 'furniture'; // Móveis
    case OFFICE_SUPPLIES = 'office_supplies'; // Material de escritório
    case CLOTHING = 'clothing'; // Roupas
    case FOOTWEAR = 'footwear'; // Calçados
    case ACCESSORIES = 'accessories'; // Acessórios
    case AUTOMOTIVE = 'automotive'; // Automotivo
    case TOOLS = 'tools'; // Ferramentas
    case CONSTRUCTION = 'construction'; // Construção
    case PET_SUPPLIES = 'pet_supplies'; // Produtos para pets
    case TOYS = 'toys'; // Brinquedos
    case SPORTS = 'sports'; // Esportes
    case BOOKS = 'books'; // Livros
    case STATIONERY = 'stationery'; // Papelaria
    case BEAUTY = 'beauty'; // Beleza / Cosméticos
    case GARDEN = 'garden'; // Jardim
    case INDUSTRIAL = 'industrial'; // Industrial
    case OTHER = 'other'; // Outros
}
