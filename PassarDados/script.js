const { MongoClient } = require('mongodb');
const mysql = require('mysql2/promise');

async function migrar() {
    try {
        console.log("🔄 Iniciando migração...");

        const uri = 'mongodb://mongo:A7yhfCl0xmI8@easypanel.h2k.com.br:27017/hiatto_mongo?tls=false&authSource=admin&directConnection=true';
        console.log("🔗 Conectando ao MongoDB:", uri);

        const mongoClient = new MongoClient(uri);
        await mongoClient.connect();
        console.log("✅ Conectado ao MongoDB!");

        const db = mongoClient.db('hiatto_mongo');
        const collection = db.collection('ProductDerivationAdditionalDetail');

        console.log("🔗 Conectando ao MySQL...");
        const mysqlConn = await mysql.createConnection({
            host: '127.0.0.1',
            user: 'hiatto',
            password: 'hiatto@2025',
            database: 'hiatto_database'
        });
        console.log("✅ Conectado ao MySQL!");

        console.log("📥 Buscando documentos do MongoDB...");
        const docs = await collection.find().toArray();
        console.log(`✅ ${docs.length} documentos encontrados.`);

        let count = 0;
        for (let doc of docs) {
            const product_code = doc.product_code || '';
            const product_derivation_code = doc.product_derivation_code || '';
            const cost_price = doc.cost_price || 0;
            const barcode = doc.barcode || '';

            console.log(`➡️ Inserindo registro ${count + 1}:`, {
                product_code,
                product_derivation_code,
                cost_price,
                barcode
            });

            await mysqlConn.execute(`
                INSERT INTO detail_products (product_code, product_derivation_code, cost_price, barcode)
                VALUES (?, ?, ?, ?)
            `, [product_code, product_derivation_code, cost_price, barcode]);

            count++;
        }

        console.log(`✅ Migração concluída. ${count} registros inseridos.`);
        await mysqlConn.end();
        await mongoClient.close();
    } catch (err) {
        console.error("❌ Erro durante a migração:", err);
    }
}

migrar();