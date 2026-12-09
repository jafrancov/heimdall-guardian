import SqlString from 'sqlstring';

export class OrdersService {
  constructor(private readonly db: any) {}

  byCustomer(customer: string) {
    const sql = 'SELECT * FROM orders WHERE customer = ' + SqlString.escape(customer);
    return this.db.query(sql);
  }
}
