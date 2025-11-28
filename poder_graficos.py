#!/usr/bin/env python3

import pandas as pd
import matplotlib
matplotlib.use('Agg')  # Para servidor web
import matplotlib.pyplot as plt
import seaborn as sns
import numpy as np
import sys
import io
import json
from scipy import stats

sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding="utf-8")

def analisar_correlacoes(data):
    """Analisa correlações e retorna insights textuais"""
    num_data = data.select_dtypes(include=["number"])
    correlacoes = num_data.corr()
    
    insights = []
    
    # Encontra correlações fortes (> 0.7)
    for i in range(len(correlacoes.columns)):
        for j in range(i+1, len(correlacoes.columns)):
            corr_val = correlacoes.iloc[i, j]
            col1, col2 = correlacoes.columns[i], correlacoes.columns[j]
            
            if abs(corr_val) > 0.7:
                tipo = "diretamente" if corr_val > 0 else "inversamente"
                insights.append(f"📈 {col1} está {tipo} relacionada com {col2} (correlação: {corr_val:.3f})")
            elif abs(corr_val) > 0.5:
                tipo = "positivamente" if corr_val > 0 else "negativamente"
                insights.append(f"📊 {col1} tem relação {tipo} moderada com {col2} (correlação: {corr_val:.3f})")
    
    return correlacoes, insights

def criar_grafico_overlap(semanas_data, semana_nums):
    """Cria gráfico com overlapp de múltiplas semanas"""
    plt.figure(figsize=(12, 8))
    cores = ['blue', 'red', 'green', 'orange']
    
    for i, (data, num) in enumerate(zip(semanas_data, semana_nums)):
        if 'total' in data.columns and 'gorjeta' in data.columns:
            plt.scatter(data['total'], data['gorjeta'], 
                       alpha=0.6, color=cores[i], label=f'Semana {num}')
    
    plt.xlabel('Total da Conta (R$)')
    plt.ylabel('Gorjeta (R$)')
    plt.title('Relação Total vs Gorjeta - Múltiplas Semanas')
    plt.legend()
    plt.grid(True, alpha=0.3)
    
    # Salva o gráfico
    plt.savefig('/var/www/html/mineracao/grafico_overlap.png', dpi=100, bbox_inches='tight')
    plt.close()

# Processa todas as semanas
semanas_data = []
semanas_insights = []

for semana in range(1, 5):
    try:
        arquivo = f"/var/www/html/mineracao/semana{semana}.csv"
        data = pd.read_csv(arquivo, dtype=str)
        
        # Limpeza dos dados
        for col in data.columns:
            data[col] = data[col].str.strip().str.replace(',','.', regex=False)
            data[col] = pd.to_numeric(data[col], errors='ignore')
        
        correlacoes, insights = analisar_correlacoes(data)
        semanas_data.append(data)
        semanas_insights.append(insights)
        
        print(f"=== SEMANA {semana} ===")
        print("Correlações:")
        print(correlacoes)
        print("\nInsights:")
        for insight in insights:
            print(insight)
        print("="*50)
        
    except Exception as e:
        print(f"ERRO Semana {semana}: {e}")
        semanas_data.append(None)
        semanas_insights.append([])

# Cria gráfico overlapp se tivermos dados
dados_validos = [d for d in semanas_data if d is not None]
if len(dados_validos) > 1:
    criar_grafico_overlap(dados_validos, [1,2,3,4])
    print("\n📊 GRÁFICO OVERLAP: grafico_overlap.png gerado com sucesso!")
