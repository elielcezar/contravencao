# Nova loja com este tema

O tema é o mesmo para todas as lojas. Cada loja tem a sua instalação do WordPress (banco e domínio próprios) e guarda a sua identidade no admin. Logotipo e mascote vazios não aparecem; cores, fontes, selos e Facebook vazios usam o padrão do tema (os da Contravenção).

O menu do tema no admin leva o nome do site (Configurações > Geral > Título do site).

O **Painel** do admin tem um "Checklist da loja" que confere boa parte desta lista sozinho (logotipo, SAC, selos, Facebook, entrega, pagamento, páginas legais, modo "Em breve"…) e leva direto à tela de cada item.

## 1. Instalação

- [ ] Domínio, hospedagem e SSL
- [ ] WordPress + plugins: WooCommerce, ACF Pro, PagBank, Complianz, UpdraftPlus, Importador Rápido de Produtos, Avisos de Prova Social
- [ ] Tema `contravencao` (deste repositório) ativado
- [ ] Ou: clonar uma loja-modelo sem produtos pelo UpdraftPlus e pular os itens já configurados

## 2. Identidade (menu do tema > Identidade)

- [ ] **Logotipo:** arquivo SVG. Sem cor definida na raiz ele vira `currentColor` (branco sobre a foto da home, preto no topo fixo) e também é o letreiro grande do rodapé. Sem logotipo: o nome do site em texto
- [ ] **Mascote:** menu do celular e rodapé (versão clara, o rodapé é escuro). Em branco: sem mascote
- [ ] **Cores:** texto, fundo escuro, destaques, fundo claro, promoção, selo de promoção, estrelas
- [ ] **Fontes:** um ou mais links (Google Fonts ou outro serviço) + nome das 3 famílias
- [ ] **Selos do rodapé:** os da loja nova. Sem selos: desligar (os padrão são da Contravenção)
- [ ] **Facebook:** código de verificação do domínio novo, ou apagar

Também: Aparência > Personalizar > Identidade do site > Ícone do site (favicon).

## 3. Textos e contato (menu do tema > Geral)

- [ ] Topbar
- [ ] Pagamento: parcelas e parcela mínima
- [ ] Frete grátis: textos
- [ ] **Rodapé: WhatsApp, e-mail, horário e copyright.** Os padrões são da Contravenção, troque sempre

## 4. Home (menu do tema > Home)

- [ ] Hero, categorias, faixas, banner, frase, depoimentos, editorial, vitrine e blog

## 5. WooCommerce

- [ ] Configurações > Geral: endereço da loja
- [ ] Entrega: zonas e frete grátis
- [ ] Pagamentos > PagBank: token de produção, chave Pix cadastrada na conta, debug desligado. Testar com e-mail diferente do da conta PagBank e pedido de alguns reais
- [ ] Produtos > Personalizar > Imagens do produto: miniatura 1:1
- [ ] Visibilidade do site: "Em breve" até o lançamento
- [ ] Prova social (WooCommerce > Prova social): tipos, páginas e cores

## 6. Conteúdo e legal

- [ ] Menus: principal, topbar, rodapé
- [ ] Páginas: Termos de uso, Privacidade, Trocas e devoluções, Contato
- [ ] Complianz: banner de cookies
- [ ] Produtos pelo importador

## 7. Anúncios

- [ ] Pixel e verificação de domínio no Meta Business
- [ ] Desligar "Em breve" e fazer um pedido de teste real
