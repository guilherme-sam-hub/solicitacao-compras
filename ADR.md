# Decisões de Arquitetura e Justificativas

> **Projeto:** Sistema de Solicitação de Compras\
> **Tipo:** Extensão\
> **Instituição:** Centro Universitário Celso Lisboa\
> **Público-alvo:** Universidade do Estado do Rio de Janeiro (UERJ)\
> **Departamento/Órgão:** Divisão de Teatro\
> **Última atualização:** 11 de Dezembro de 2026

---

## 1. Introdução
Este documento registra as principais decisões de arquitetura e design técnico tomadas durante o desenvolvimento do sistema. O objetivo é manter a rastreabilidade das escolhas, garantindo que novas integrações ou futuras manutenções compreendam o contexto, os padrões institucionais e as justificativas técnicas por trás de cada tecnologia ou padrão adotado.

---

## 2. Decisões de Arquitetura e Justificativas

A tabela abaixo detalha as escolhas tecnológicas e de design, as alternativas que foram avaliadas e os motivos (técnicos, normativos ou de negócio) que levaram à decisão final.

| Decisão | Alternativa Considerada | Justificativa / Por que foi escolhida |
| :--- | :--- | :--- |
| **PHP + Laravel** | Python (Django, Flask) | **Conformidade Normativa:** Exigência da DINFO/UERJ (Art. 6º da IN 002/2022). Para hospedar no Data Center da universidade, o sistema deve obrigatoriamente ser desenvolvido em PHP com Apache. |
| **MySQL** | PostgreSQL | **Conformidade e Suporte:** Permitido pela mesma normativa (Art. 5º) e amplamente suportado no ambiente da UERJ. Embora o Laravel abstraia bem o driver de banco, o MySQL facilita e acelera o processo de homologação no ambiente de produção. |
| **Máquina de Estados (Spatie)** | Enum simples ou *status string* | **Integridade de Fluxo:** Impede transições ilegais por construção (ex: finalizar compra sem autorização prévia). Garante a integridade do fluxo de pedidos sem depender exclusivamente de validação manual no *controller*. |
| **UUID público para o solicitante** | ID *auto-incremento* (Int) | **Privacidade e Segurança:** Evita a enumeração de pedidos alheios (IDOR). IDs sequenciais são previsíveis; o uso de UUID v4 adiciona uma camada de privacidade e ofuscação, permitindo que o solicitante acompanhe o pedido sem exigir login obrigatório. |
| **SQLite em dev / MySQL em produção** | MySQL em ambos os ambientes | **Agilidade no Desenvolvimento:** Permite um ambiente de desenvolvimento local com "zero configuração" (apenas um arquivo), acelerando o *onboarding* de novos desenvolvedores, enquanto a produção utiliza o banco homologado pela instituição. |
| **E-mails em fila (`ShouldQueue`)** | Envio síncrono | **Performance e Resiliência:** Não trava a interface do usuário (HTTP response) aguardando o SMTP. Se o servidor de e-mails da UERJ falhar ou estiver lento, o *job* é reprocessado em *background* sem perder a notificação ao usuário. |

---

## 3. Premissas do Ambiente (UERJ/DINFO)

Para fins de consulta rápida, as principais premissas que guiam as decisões deste projeto são:

* **Linguagem de Backend:** PHP (conforme Art. 6º da IN 002/2022).
* **Servidor Web:** Apache (conforme Art. 6º da IN 002/2022).
* **Banco de Dados Relacional:** MySQL (conforme Art. 5º da IN 002/2022).
* **Autenticação:** Interna.
* **Hospedagem:** Auto-hospedado.

---

## 4. Histórico de Revisão das Decisões

| Data | Decisão Alterada/Adicionada | Autor | Motivo da Mudança |
| :--- | :--- | :--- | :--- |
| 2026-12-11 | Criação do documento e registro inicial das decisões | guilherme-sam-hub | Documentação inicial para submissão/homologação. |
