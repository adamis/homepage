-- Atualiza dados do currículo com parágrafos e quebras de linha corretas
-- Execute se você já rodou o schema antes e precisa corrigir a formatação

UPDATE curriculo_perfil SET resumo = 'Sou Desenvolvedor Java Sênior com mais de 10 anos de experiência em desenvolvimento backend e fullstack. Atuei como Tech Lead nos últimos anos, liderando projetos de missão crítica em ambientes corporativos com Java, Spring Boot, JSF, Angular e Oracle.

Tenho sólida experiência em projetos com foco em performance, monitoramento (Splunk, Dynatrace), cloud (Red Hat OpenShift) e metodologias ágeis. Estou atualmente focado em obter a certificação AWS Cloud Practitioner para expandir minha atuação em ambientes cloud-native.'
WHERE nome = 'Adamis Starling da Rocha';

UPDATE curriculo_experiencia SET responsabilidades = 'Liderança técnica de equipe em projetos Java corporativos com foco em performance e alta disponibilidade
Implantação de pipelines CI/CD e integração com ferramentas de monitoramento
Mentoria de desenvolvedores e revisão de código focada em boas práticas e qualidade
Adoção rigorosa de boas práticas de desenvolvimento e uso constante de design patterns
Aplicação de JPA e EJB em projetos de grande porte com foco em escalabilidade e manutenibilidade'
WHERE empresa = 'Fiserv';

UPDATE curriculo_experiencia SET responsabilidades = 'Desenvolvimento e manutenção de sistemas internos e externos para órgãos públicos
Criação de interfaces ricas em JSF e Angular para portais de serviços
Integração com sistemas legados e modernização gradual das aplicações
Otimização de consultas e desempenho de sistemas em banco Oracle'
WHERE empresa = 'CODIUB – Companhia de Desenvolvimento de Uberaba';
