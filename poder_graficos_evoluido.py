#!/usr/bin/env python3

import pandas as pd
import matplotlib
matplotlib.use('Agg')
import matplotlib.pyplot as plt
import seaborn as sns
import numpy as np
import sys
import io
import json
from scipy import stats

sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding="utf-8")

def detectar_colunas_novas(data):
    """Detecta se há colunas novas como 'lucro'"""
    colunas_esperadas = ['total', 'gorjeta', 'numero_pessoas']
    colunas_novas = []
    
    if 'lucro' in data.columns:
        colunas_novas.append('lucro')
    if 'despesas' in data.columns:
        colunas_novas.append('despesas')
    if 'impostos' in data.columns:
        colunas_novas.append('impostos')
        
    return colunas_novas

def analisar_impacto_lucro(data):
    """Analisa especificamente o impacto da coluna lucro"""
    insights = []
    
    if 'lucro' in data.columns:
        # Correlação do lucro com outras variáveis
        num_data = data.select_dtypes(include=["number"])
        correlacoes = num_data.corr()
        
        lucro_corrs = correlacoes['lucro'].drop('lucro')
        
        for coluna, correl in lucro_corrs.items():
            if abs(correl) > 0.6:
                tipo = "aumenta" if correl > 0 else "diminui"
                insights.append(f"💰 LUCRO: {coluna} {tipo} o lucro (correlação: {correl:.3f})")
        
        # Top 5 maiores lucros
        top_lucros = data.nlargest(5, 'lucro')[['lucro', 'total', 'gorjeta', 'numero_pessoas']]
        insights.append("🏆 TOP 5 LUCROS:")
        for idx, row in top_lucros.iterrows():
            insights.append(f"   R$ {row['lucro']:.2f} (Total: R$ {row['total']:.2f}, Pessoas: {row['numero_pessoas']})")
    
    return insights

def analisar_correlacoes_evoluida(data):
    """Versão evoluída da análise de correlações"""
    num_data = data.select_dtypes(include=["number"])
    correlacoes = num_data.corr()
    
    insights = []
    colunas_novas = detectar_colunas_novas(data)
    
    # Análise geral de correlações
    for i in range(len(correlacoes.columns)):
        for j in range(i+1, len(correlacoes.columns)):
            corr_val = correlacoes.iloc[i, j]
            col1, col2 = correlacoes.columns[i], correlacoes.columns[j]
            
            if abs(corr_val) > 0.8:
                tipo = "FORTEMENTE DIRETA" if corr_val > 0 else "FORTEMENTE INVERSA"
                insights.append(f"🎯 {col1} ↔ {col2}: {tipo} (r={corr_val:.3f})")
            elif abs(corr_val) > 0.6:
                tipo = "diretamente" if corr_val > 0 else "inversamente"
                insights.append(f"📈 {col1} está {tipo} relacionada com {col2} (r={corr_val:.3f})")
    
    # Análise específica para colunas novas
    if colunas_novas:
        insights.append(f"🚨 COLUNAS NOVAS DETECTADAS: {', '.join(colunas_novas)}")
        
    # Análise do lucro se existir
    insights.extend(analisar_impacto_lucro(data))
    
    return correlacoes, insights

def criar_graficos_evoluidos(semanas_data, semana_nums):
    """Cria múltiplos gráficos incluindo análise de lucro"""
    fig, axes = plt.subplots(2, 2, figsize=(15, 12))
    cores = ['blue', 'red', 'green', 'orange', 'purple', 'brown']
    
    # Gráfico 1: Total vs Gorjeta (overlap)
    for i, (data, num) in enumerate(zip(semanas_data, semana_nums)):
        if data is not None and 'total' in data.columns and 'gorjeta' in data.columns:
            axes[0,0].scatter(data['total'], data['gorjeta'], 
                            alpha=0.6, color=cores[i], label=f'Semana {num}', s=50)
    
    axes[0,0].set_xlabel('Total da Conta (R$)')
    axes[0,0].set_ylabel('Gorjeta (R$)')
    axes[0,0].set_title('Relação Total vs Gorjeta - Todas as Semanas')
    axes[0,0].legend()
    axes[0,0].grid(True, alpha=0.3)
    
    # Gráfico 2: Lucro vs Total (se disponível)
    for i, (data, num) in enumerate(zip(semanas_data, semana_nums)):
        if data is not None and 'lucro' in data.columns and 'total' in data.columns:
            axes[0,1].scatter(data['total'], data['lucro'], 
                            alpha=0.7, color=cores[i], label=f'Semana {num}', s=60)
            axes[0,1].set_xlabel('Total da Conta (R$)')
            axes[0,1].set_ylabel('Lucro (R$)')
            axes[0,1].set_title('Relação Total vs Lucro')
            axes[0,1].legend()
            axes[0,1].grid(True, alpha=0.3)
        else:
            axes[0,1].text(0.5, 0.5, 'Dados de Lucro\nNão Disponíveis', 
                          ha='center', va='center', transform=axes[0,1].transAxes, fontsize=12)
            axes[0,1].set_title('Relação Total vs Lucro')
    
    # Gráfico 3: Evolução temporal das médias
    medias_total = []
    medias_gorjeta = []
    medias_lucro = []
    
    for data in semanas_data:
        if data is not None:
            medias_total.append(data['total'].mean() if 'total' in data.columns else 0)
            medias_gorjeta.append(data['gorjeta'].mean() if 'gorjeta' in data.columns else 0)
            medias_lucro.append(data['lucro'].mean() if 'lucro' in data.columns else 0)
    
    semanas = range(1, len(semanas_data) + 1)
    axes[1,0].plot(semanas, medias_total, 'o-', label='Média Total', linewidth=2, markersize=8)
    axes[1,0].plot(semanas, medias_gorjeta, 's-', label='Média Gorjeta', linewidth=2, markersize=8)
    if any(medias_lucro):
        axes[1,0].plot(semanas, medias_lucro, '^-', label='Média Lucro', linewidth=2, markersize=8)
    axes[1,0].set_xlabel('Semana')
    axes[1,0].set_ylabel('Valor Médio (R$)')
    axes[1,0].set_title('Evolução das Médias Semanais')
    axes[1,0].legend()
    axes[1,0].grid(True, alpha=0.3)
    
    # Gráfico 4: Distribuição do lucro (boxplot)
    lucros_por_semana = []
    for data in semanas_data:
        if data is not None and 'lucro' in data.columns:
            lucros_por_semana.append(data['lucro'])
    
    if lucros_por_semana:
        axes[1,1].boxplot(lucros_por_semana, labels=[f'Sem {i+1}' for i in range(len(lucros_por_semana))])
        axes[1,1].set_ylabel('Lucro (R$)')
        axes[1,1].set_title('Distribuição do Lucro por Semana')
    else:
        axes[1,1].text(0.5, 0.5, 'Dados de Lucro\nNão Disponíveis', 
                      ha='center', va='center', transform=axes[1,1].transAxes, fontsize=12)
        axes[1,1].set_title('Distribuição do Lucro por Semana')
    
    plt.tight_layout()
    plt.savefig('/var/www/html/mineracao/graficos_evoluidos.png', dpi=100, bbox_inches='tight')
    plt.close()

# Processamento principal
semanas_data = []
semanas_insights = []
colunas_novas_globais = set()

print("🔍 INICIANDO ANÁLISE EVOLUÍDA - DETECÇÃO DE NOVAS COLUNAS")
print("="*60)

for semana in range(1, 5):
    try:
        arquivo = f"/var/www/html/mineracao/lucrosemana{semana}.csv"
        #arquivo = f"/var/www/html/mineracao/semana{semana}.csv"
        data = pd.read_csv(arquivo, dtype=str)
        
        # Limpeza dos dados
        for col in data.columns:
            data[col] = data[col].str.strip().str.replace(',','.', regex=False)
            data[col] = pd.to_numeric(data[col], errors='ignore')
        
        # Detecta colunas novas
        colunas_novas = detectar_colunas_novas(data)
        colunas_novas_globais.update(colunas_novas)
        
        correlacoes, insights = analisar_correlacoes_evoluida(data)
        semanas_data.append(data)
        semanas_insights.append(insights)
        
        print(f"=== SEMANA {semana} ===")
        print(f"📊 Colunas disponíveis: {list(data.columns)}")
        if colunas_novas:
            print(f"🚨 COLUNAS NOVAS: {colunas_novas}")
        
        print("\nCorrelações:")
        print(correlacoes)
        print("\nInsights:")
        for insight in insights:
            print(insight)
        print("="*50)
        
    except Exception as e:
        print(f"❌ ERRO Semana {semana}: {e}")
        semanas_data.append(None)
        semanas_insights.append([])

# Cria gráficos evoluídos
dados_validos = [d for d in semanas_data if d is not None]
if dados_validos:
    criar_graficos_evoluidos(semanas_data, [1,2,3,4])
    print(f"\n📊 GRÁFICOS EVOLUÍDOS: graficos_evoluidos.png gerado com sucesso!")

# Resumo global
print(f"\n📋 RESUMO GLOBAL:")
print(f"Colunas novas detectadas: {list(colunas_novas_globais) if colunas_novas_globais else 'Nenhuma'}")
