<script setup>
import SidebarToggler from '@/components/SidebarToggler.vue';
</script>
<template>
  <div class="sidebar flex-shrink-0 p-3 bg-secondary">
    <ul class="list-unstyled ps-0">
      <SidebarToggler
        title="Financeiro"
        collapse-id="financial-collapse"
        :links="[
          { text: 'Resumo Financeiro', routeName: 'financialSummary' },
          { text: 'Contas a Pagar', routeName: 'payments' },
          { text: 'Contas a Receber', routeName: 'receipts' },
        ]"
      />
      <SidebarToggler
        title="RH"
        collapse-id="rh-collapse"
        :links="[
          { text: 'Funcionários', routeName: 'employees' },
          { text: 'Holerites', routeName: 'payslips' },
        ]"
      />
      <SidebarToggler
        title="Parceiros"
        collapse-id="partners-collapse"
        :links="[{ text: 'Clientes e Fornecedores', routeName: 'partners' }]"
      />
      <SidebarToggler
        title="Produtos"
        collapse-id="products-collapse"
        :links="[{ text: 'Lista de Produtos', routeName: 'products' }]"
      />
      <SidebarToggler
        title="Estoque"
        collapse-id="stock-collapse"
        :links="[{ text: 'Movimentações de Estoque', routeName: 'entries' }]"
      />
      <SidebarToggler
        title="Pedidos"
        collapse-id="sales-collapse"
        :links="[
          { text: 'Resumo de Pedidos', routeName: 'salesSummary' },
          { text: 'Pedidos', routeName: 'sales' },
        ]"
      />
    </ul>
  </div>
</template>
